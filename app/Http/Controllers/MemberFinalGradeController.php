<?php

namespace App\Http\Controllers;

use App\Models\FinalGradeRecord;
use Illuminate\Support\Facades\Auth;

class MemberFinalGradeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'anggota', 403);

        // Ambil satu record penilaian yang paling baru,
        // tanpa memandang statusnya.
        $latestRecord = FinalGradeRecord::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        // Nilai hanya boleh ditampilkan jika record terbaru approved.
        $record = (
            $latestRecord && $latestRecord->status === 'approved'
        ) ? $latestRecord : null;

        $gradeStatus = $latestRecord
            ? $latestRecord->status
            : 'not_available';

        $moduleScores = [];

        if ($record) {
            $moduleScores = $record->module_scores ?? [];

            if (is_string($moduleScores)) {
                $moduleScores = json_decode($moduleScores, true) ?? [];
            }
        }

        return view('member.final-grades.index', compact(
            'record',
            'moduleScores',
            'gradeStatus'
        ));
    }
}
