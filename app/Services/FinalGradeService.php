<?php

namespace App\Services;

use App\Models\FinalGradeRecord;
use App\Models\FinalGradeSetting;
use App\Models\LanguageGroup;
use App\Models\User;
use App\Models\Module;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinalGradeService
{
    /**
     * Menghitung nilai akhir seluruh anggota dalam satu kelompok bahasa.
     *
     * Hanya latihan assessment yang dihitung.
     * Latihan mandiri tidak masuk perhitungan.
     */
    public function calculateForGroup(
        LanguageGroup $languageGroup,
        User $actor,
        ?User $onlyMember = null
    ): Collection {

        $modules = Module::where(
            'language_group_id',
            $languageGroup->id
        )
            ->whereHas('practices', function ($query) {
                $query->where('type', 'assessment')
                    ->whereNotNull('start_at')
                    ->whereNotNull('deadline_at');
            })
            ->with(['practices' => function ($query) {
                $query->where('type', 'assessment')
                    ->whereNotNull('start_at')
                    ->whereNotNull('deadline_at');
            }])
            ->orderBy('title')
            ->get(['id', 'title']);

        if ($modules->isEmpty()) {
            throw ValidationException::withMessages([
                'final_grade' => 'Belum ada modul dengan latihan penilaian yang memiliki jadwal pada kelompok bahasa ini.',
            ]);
        }

        $setting = FinalGradeSetting::firstOrCreate(
            ['language_group_id' => $languageGroup->id],
            ['passing_score' => 75]
        );

        $memberQuery = User::where('role', 'anggota')
            ->where('language_group_id', $languageGroup->id);

        if ($onlyMember !== null) {
            $memberQuery->where('id', $onlyMember->id);
        }

        $members = $memberQuery
            ->orderBy('name')
            ->get();

        if ($members->isEmpty()) {
            return collect();
        }

        $practiceIds = $modules
            ->flatMap(function ($module) {
                return $module->practices->pluck('id');
            })
            ->values();

        /*
         * Ambil seluruh percobaan yang memenuhi syarat.
         * Koreksi memakai corrected_score.
         * Pembatalan tidak ikut dihitung.
         */
        $attempts = DB::table('quiz_attempts')
            ->join(
                'module_practices',
                'quiz_attempts.module_practice_id',
                '=',
                'module_practices.id'
            )
            ->leftJoin('quiz_attempt_adjustments as adjustments', function ($join) {
                $join->on(
                    'adjustments.quiz_attempt_id',
                    '=',
                    'quiz_attempts.id'
                )->whereRaw(
                    'adjustments.id = (
                        SELECT MAX(latest.id)
                        FROM quiz_attempt_adjustments AS latest
                        WHERE latest.quiz_attempt_id = quiz_attempts.id
                    )'
                );
            })
            ->whereIn('quiz_attempts.user_id', $members->pluck('id'))
            ->whereIn('quiz_attempts.module_practice_id', $practiceIds)
            ->where('module_practices.type', 'assessment')
            ->where('quiz_attempts.status', 'completed')
            ->whereNotNull('quiz_attempts.completed_at')
            ->whereColumn(
                'quiz_attempts.completed_at',
                '>=',
                'module_practices.start_at'
            )
            ->whereColumn(
                'quiz_attempts.completed_at',
                '<',
                'module_practices.deadline_at'
            )
            ->where('quiz_attempts.total_questions', '>', 0)
            ->where(function ($query) {
                $query->whereNull('adjustments.id')
                    ->orWhere('adjustments.action', '!=', 'void');
            })
            ->select(
                'quiz_attempts.id as attempt_id',
                'quiz_attempts.user_id',
                'quiz_attempts.module_id',
                'quiz_attempts.score',
                'quiz_attempts.total_questions',
                'adjustments.action as adjustment_action',
                'adjustments.corrected_score'
            )
            ->get();

        /*
         * Tentukan skor setiap percobaan.
         * Nilai dikonversi ke skala 0-100.
         */
        $attemptScores = $attempts->map(function ($attempt) {
            if (
                $attempt->adjustment_action === 'correct'
                && $attempt->corrected_score !== null
            ) {
                $score = (float) $attempt->corrected_score;
            } else {
                $score = (
                    (float) $attempt->score
                    / (int) $attempt->total_questions
                ) * 100;
            }

            $attempt->effective_score = round($score, 2);

            return $attempt;
        });

        // Ambil nilai tertinggi per anggota dan modul.
        $bestScores = $attemptScores
            ->groupBy(function ($attempt) {
                return $attempt->user_id
                    . '-'
                    . $attempt->module_id;
            })
            ->map(function ($items) {
                return $items->sortByDesc('effective_score')->first();
            });

        $records = collect();

        DB::transaction(function () use (
            $members,
            $modules,
            $bestScores,
            $setting,
            $languageGroup,
            $actor,
            &$records
        ) {

            foreach ($members as $member) {

                $moduleScores = [];
                $validScores = [];

                foreach ($modules as $module) {

                    $key = $member->id . '-' . $module->id;

                    $attempt = $bestScores->get($key);

                    $hasAttempt = $attempt !== null;

                    $score = $hasAttempt
                        ? (float) $attempt->effective_score
                        : null;

                    $moduleScores[] = [
                        'module_id' => $module->id,
                        'module_title' => $module->title,
                        'score' => $score,
                        'has_attempt' => $hasAttempt,
                        'attempt_id' => $hasAttempt
                            ? $attempt->attempt_id
                            : null,
                    ];

                    if ($hasAttempt) {
                        $validScores[] = $score;
                    }
                }

                $finalScore = count($validScores) > 0
                    ? round(
                        array_sum($validScores) / count($validScores),
                        2
                    )
                    : 0;

                $recordData = [
                    'user_id' => $member->id,
                    'language_group_id' => $languageGroup->id,
                    'final_score' => $finalScore,
                    'passing_score' => $setting->passing_score,
                    'total_modules' => count($validScores),
                    'module_scores' => $moduleScores,
                    'calculated_by' => $actor->id,
                    'calculated_at' => now(),
                ];

                $latestRecord = FinalGradeRecord::where(
                    'user_id',
                    $member->id
                )
                    ->where(
                        'language_group_id',
                        $languageGroup->id
                    )
                    ->orderByDesc('calculated_at')
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                if ($latestRecord && $latestRecord->status === 'pending') {

                    $latestRecord->update($recordData);

                    $record = $latestRecord->fresh();
                } else {

                    $record = FinalGradeRecord::create(
                        array_merge($recordData, [
                            'status' => 'pending',
                        ])
                    );
                }

                $records->push($record);
            }
        });

        return $records;
    }
}
