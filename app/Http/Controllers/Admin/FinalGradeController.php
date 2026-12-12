<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinalGradeRecord;
use App\Models\LanguageGroup;
use App\Models\User;
use App\Services\FinalGradeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAdjustment;
use Illuminate\Support\Facades\DB;

class FinalGradeController extends Controller
{
    /**
     * Menampilkan daftar penilaian anggota.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        $groups = $user->role === 'admin'
            ? LanguageGroup::orderBy('name')->get()
            : LanguageGroup::where('id', $user->language_group_id)->get();

        $selectedGroup = null;
        $members = collect();

        if ($user->role === 'admin' && $request->filled('language_group_id')) {
            $request->validate([
                'language_group_id' => [
                    'required',
                    'exists:language_groups,id',
                ],
            ]);

            $selectedGroup = LanguageGroup::findOrFail(
                $request->language_group_id
            );
        } elseif ($user->role === 'pengajar') {
            abort_unless($user->language_group_id, 403);

            $selectedGroup = LanguageGroup::findOrFail(
                $user->language_group_id
            );
        }

        if ($selectedGroup) {
            $members = User::where('role', 'anggota')
                ->where('language_group_id', $selectedGroup->id)
                ->orderBy('name')
                ->get();

            // Ambil seluruh riwayat penilaian kelompok.
            // Record terbaru menjadi acuan status anggota.
            $records = FinalGradeRecord::where(
                'language_group_id',
                $selectedGroup->id
            )
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get()
                ->groupBy('user_id');

            foreach ($members as $member) {
                $memberRecords = $records->get(
                    $member->id,
                    collect()
                );

                $latestRecord = $memberRecords->first();

                $member->latestPendingRecord = null;
                $member->latestApprovedRecord = null;
                $member->latestRevokedRecord = null;
                $member->latestFinalGradeRecord = $latestRecord;

                if ($latestRecord) {
                    if ($latestRecord->status === 'pending') {
                        $member->latestPendingRecord = $latestRecord;
                    } elseif ($latestRecord->status === 'approved') {
                        $member->latestApprovedRecord = $latestRecord;
                    } elseif ($latestRecord->status === 'revoked') {
                        $member->latestRevokedRecord = $latestRecord;
                    }
                }
            }
        }

        return view('admin.final-grades.index', compact(
            'groups',
            'selectedGroup',
            'members'
        ));
    }

    /**
     * Menghitung ulang nilai seluruh anggota dalam kelompok bahasa.
     */
    public function calculate(
        Request $request,
        FinalGradeService $service
    ) {
        $group = $this->resolveGroup($request);

        $records = $service->calculateForGroup(
            $group,
            Auth::user()
        );

        return redirect()
            ->route('admin.final-grades.index', [
                'language_group_id' => $group->id,
            ])
            ->with(
                'success',
                'Perhitungan nilai berhasil. '
                    . $records->count()
                    . ' anggota mendapatkan hasil penilaian baru.'
            );
    }

    /**
     * Menyetujui hasil penilaian seorang anggota.
     */
    public function approve(FinalGradeRecord $record)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        $this->authorizeGroup($record->language_group_id);

        abort_unless(
            $record->status === 'pending',
            403,
            'Penilaian ini sudah diproses.'
        );

        // Pastikan tidak ada hasil perhitungan yang lebih baru.
        $latestPending = FinalGradeRecord::where('user_id', $record->user_id)
            ->where('language_group_id', $record->language_group_id)
            ->where('status', 'pending')
            ->latest('created_at')
            ->first();

        abort_unless(
            $latestPending && $latestPending->id === $record->id,
            403,
            'Ada hasil perhitungan yang lebih baru. Silakan periksa hasil terbaru.'
        );

        $record->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('admin.final-grades.index', [
                'language_group_id' => $record->language_group_id,
            ])
            ->with('success', 'Nilai anggota berhasil disetujui.');
    }

    /**
     * Menyetujui kembali nilai akhir yang pernah dibatalkan.
     */
    public function restoreApproval(FinalGradeRecord $record)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        $this->authorizeGroup($record->language_group_id);

        abort_unless(
            $record->status === 'revoked',
            422,
            'Hanya nilai yang dibatalkan yang dapat disetujui kembali.'
        );

        // Pastikan record ini masih merupakan penilaian terbaru anggota.
        $latestRecord = FinalGradeRecord::where(
            'user_id',
            $record->user_id
        )
            ->where('language_group_id', $record->language_group_id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        abort_unless(
            $latestRecord && $latestRecord->id === $record->id,
            422,
            'Penilaian ini bukan hasil terbaru anggota.'
        );

        $record->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        // Data pembatalan tidak dihapus agar riwayat pembatalan tetap tersimpan.

        return redirect()
            ->route('admin.final-grades.index', [
                'language_group_id' => $record->language_group_id,
            ])
            ->with(
                'success',
                'Nilai akhir berhasil disetujui kembali.'
            );
    }

    /**
     * Menentukan kelompok bahasa yang boleh dikelola pengguna.
     */
    private function resolveGroup(Request $request): LanguageGroup
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        if ($user->role === 'admin') {
            $validated = $request->validate([
                'language_group_id' => [
                    'required',
                    'exists:language_groups,id',
                ],
            ]);

            return LanguageGroup::findOrFail(
                $validated['language_group_id']
            );
        }

        abort_unless($user->language_group_id, 403);

        return LanguageGroup::findOrFail($user->language_group_id);
    }

    /**
     * Menampilkan detail penilaian anggota.
     */
    public function show(FinalGradeRecord $record)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        $this->authorizeGroup($record->language_group_id);

        $record->load([
            'user',
            'languageGroup',
            'calculatedBy',
            'approvedBy',
            'revokedBy',
        ]);

        $moduleScores = $record->module_scores ?? [];

        $moduleIds = collect($moduleScores)
            ->pluck('module_id')
            ->filter()
            ->unique()
            ->values();

        $attempts = QuizAttempt::with([
            'user',
            'module',
            'practice',
            'answers',
            'questionSnapshots',
            'adjustments.performedBy',
        ])
            ->where('user_id', $record->user_id)
            ->whereIn('module_id', $moduleIds)
            ->whereHas('practice', function ($query) {
                $query->where('type', 'assessment');
            })
            ->orderByDesc('completed_at')
            ->get();

        return view('admin.final-grades.show', compact(
            'record',
            'moduleScores',
            'attempts'
        ));
    }

    /**
     * Membatalkan persetujuan nilai akhir.
     */
    public function revoke(Request $request, FinalGradeRecord $record)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        $this->authorizeGroup($record->language_group_id);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        abort_unless(
            $record->status === 'approved',
            422,
            'Hanya nilai yang sudah disetujui yang dapat dibatalkan.'
        );

        $record->update([
            'status' => 'revoked',
            'revoked_by' => $user->id,
            'revoked_at' => now(),
            'revocation_reason' => $validated['reason'],
        ]);

        return redirect()
            ->route('admin.final-grades.show', $record->id)
            ->with('success', 'Persetujuan nilai akhir berhasil dibatalkan.');
    }

    /**
     * Membatalkan percobaan kuis.
     */
    public function voidAttempt(Request $request, QuizAttempt $attempt)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        abort_unless(
            $attempt->status === 'completed',
            422,
            'Hanya percobaan yang sudah selesai yang dapat dibatalkan.'
        );

        $this->authorizeAttemptGroup($attempt);

        DB::transaction(function () use ($attempt, $user, $validated) {
            $attempt = QuizAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            $latest = QuizAttemptAdjustment::where(
                'quiz_attempt_id',
                $attempt->id
            )->latest('id')->first();

            $originalScore = $latest && $latest->action === 'correct'
                ? (float) $latest->corrected_score
                : (
                    (float) $attempt->score
                    / max(1, (int) $attempt->total_questions)
                ) * 100;

            QuizAttemptAdjustment::create([
                'quiz_attempt_id' => $attempt->id,
                'action' => 'void',
                'original_score' => round($originalScore, 2),
                'corrected_score' => null,
                'reason' => $validated['reason'],
                'performed_by' => $user->id,
            ]);
        });

        return back()->with(
            'success',
            'Percobaan kuis berhasil dibatalkan.'
        );
    }

    /**
     * Mengoreksi skor percobaan kuis.
     */
    public function correctAttempt(Request $request, QuizAttempt $attempt)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['admin', 'pengajar']),
            403
        );

        $validated = $request->validate([
            'corrected_score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        abort_unless(
            $attempt->status === 'completed',
            422,
            'Hanya percobaan yang sudah selesai yang dapat dikoreksi.'
        );

        $this->authorizeAttemptGroup($attempt);

        DB::transaction(function () use ($attempt, $user, $validated) {
            $attempt = QuizAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            $latest = QuizAttemptAdjustment::where(
                'quiz_attempt_id',
                $attempt->id
            )->latest('id')->first();

            abort_if(
                $latest && $latest->action === 'void',
                422,
                'Percobaan ini sudah dibatalkan. Tidak dapat dikoreksi.'
            );

            $originalScore = $latest && $latest->action === 'correct'
                ? (float) $latest->corrected_score
                : (
                    (float) $attempt->score
                    / max(1, (int) $attempt->total_questions)
                ) * 100;

            QuizAttemptAdjustment::create([
                'quiz_attempt_id' => $attempt->id,
                'action' => 'correct',
                'original_score' => round($originalScore, 2),
                'corrected_score' => $validated['corrected_score'],
                'reason' => $validated['reason'],
                'performed_by' => $user->id,
            ]);
        });

        return back()->with(
            'success',
            'Skor percobaan kuis berhasil dikoreksi.'
        );
    }

    /**
     * Memastikan percobaan berasal dari kelompok bahasa yang boleh dikelola.
     */
    private function authorizeAttemptGroup(QuizAttempt $attempt): void
    {
        $attempt->loadMissing('user');

        abort_unless(
            $attempt->user
                && $attempt->user->role === 'anggota',
            404
        );

        $this->authorizeGroup(
            (int) $attempt->user->language_group_id
        );
    }

    /**
     * Memastikan pengguna hanya mengakses kelompok bahasanya.
     */
    private function authorizeGroup(int $languageGroupId): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        abort_unless(
            $user->role === 'pengajar'
                && (int) $user->language_group_id === $languageGroupId,
            403
        );
    }
}
