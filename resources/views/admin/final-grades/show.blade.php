
@extends('layouts.admin')

@section('page_title', 'Detail Penilaian Akhir')
@section('breadcrumb', 'Halaman / Penilaian Akhir / Detail')

@section('content')

<div class="final-grade-page">

    <div class="final-grade-header">
        <div>
            <h1>Detail Penilaian Akhir</h1>
            <p>Rincian nilai akhir dan riwayat percobaan anggota.</p>
        </div>

        <a href="{{ route('admin.final-grades.index', ['language_group_id' => $record->language_group_id]) }}"
           class="final-grade-back-button">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI ANGGOTA --}}
    <div class="final-grade-detail-card">
        <h3>Informasi Anggota</h3>

        <table class="final-grade-detail-info">
            <tr>
                <td>Nama Anggota</td>
                <td>{{ $record->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>{{ $record->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <td>Kelompok Bahasa</td>
                <td>{{ $record->languageGroup->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jumlah Modul</td>
                <td>{{ $record->total_modules }}</td>
            </tr>
            <tr>
                <td>Nilai Akhir</td>
                <td>
                    <strong>
                        {{ number_format((float) $record->final_score, 2) }}
                    </strong>
                </td>
            </tr>
            <tr>
                <td>Nilai Kelulusan</td>
                <td>{{ number_format((float) $record->passing_score, 2) }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    @if ($record->status === 'approved')
                        <span class="final-grade-status approved">Disetujui</span>
                    @elseif ($record->status === 'pending')
                        <span class="final-grade-status pending">Menunggu Persetujuan</span>
                    @elseif ($record->status === 'revoked')
                        <span class="final-grade-status revoked">Persetujuan Dibatalkan</span>
                    @else
                        <span class="final-grade-status empty">{{ $record->status }}</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td>Waktu Perhitungan</td>
                <td>{{ $record->calculated_at?->format('d-m-Y H:i') ?? '-' }}</td>
            </tr>
            <tr>
                <td>Dihitung Oleh</td>
                <td>{{ $record->calculatedBy->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- RIWAYAT PERSETUJUAN --}}
    @if ($record->approved_at)
        <div class="final-grade-detail-card">
            <h3>Riwayat Persetujuan</h3>

            <p>
                Disetujui oleh:
                <strong>{{ $record->approvedBy->name ?? '-' }}</strong>
            </p>

            <p>
                Waktu persetujuan:
                {{ $record->approved_at->format('d-m-Y H:i') }}
            </p>
        </div>
    @endif

    @if ($record->status === 'revoked')
        <div class="final-grade-detail-card">
            <h3>Informasi Pembatalan</h3>

            <p>
                Dibatalkan oleh:
                <strong>{{ $record->revokedBy->name ?? '-' }}</strong>
            </p>

            <p>
                Waktu pembatalan:
                {{ $record->revoked_at?->format('d-m-Y H:i') ?? '-' }}
            </p>

            <p>
                Alasan:
                {{ $record->revocation_reason ?? '-' }}
            </p>
        </div>
    @endif

    {{-- TINDAKAN PERSETUJUAN --}}
    @if ($record->status === 'pending')
        <div class="final-grade-detail-card">
            <h3>Tindakan Penilaian</h3>

            <form action="{{ route('admin.final-grades.approve', $record->id) }}"
                  method="POST"
                  onsubmit="return confirm('Setujui nilai akhir anggota ini?')">
                @csrf

                <button type="submit" class="final-grade-approve-button">
                    Setujui Nilai Akhir
                </button>
            </form>
        </div>
    @elseif ($record->status === 'approved')
        <div class="final-grade-detail-card">
            <h3>Batalkan Persetujuan</h3>

            <form action="{{ route('admin.final-grades.revoke', $record->id) }}"
                  method="POST"
                  onsubmit="return confirm('Batalkan persetujuan nilai akhir ini?')">
                @csrf

                <label for="revoke-reason">Alasan Pembatalan</label>

                <textarea id="revoke-reason"
                          name="reason"
                          rows="3"
                          required
                          minlength="5"
                          maxlength="1000"
                          placeholder="Masukkan alasan pembatalan..."></textarea>

                <button type="submit" class="final-grade-revoke-button">
                    Batalkan Persetujuan
                </button>
            </form>
        </div>
    @endif

    {{-- NILAI SETIAP MODUL --}}
    <div class="final-grade-detail-card">
        <h3>Rincian Nilai Setiap Modul</h3>

        <div class="final-grade-table-wrapper">
            <table class="final-grade-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Modul</th>
                        <th>Nilai Terbaik</th>
                        <th>Percobaan Terpilih</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($moduleScores as $index => $moduleScore)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $moduleScore['module_title'] ?? '-' }}</td>
                            <td>
                                <strong>
                                    {{ number_format((float) ($moduleScore['score'] ?? 0), 2) }}
                                </strong>
                            </td>
                            <td>
                                @if (!empty($moduleScore['attempt_id']))
                                    Percobaan #{{ $moduleScore['attempt_id'] }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="final-grade-empty">
                                Belum ada rincian nilai modul.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- SELURUH RIWAYAT PERCOBAAN --}}
    <div class="final-grade-detail-card">
        <h3>Riwayat Percobaan Kuis</h3>

        @forelse ($moduleScores as $moduleScore)

            @php
                $moduleAttempts = $attempts
                    ->where('module_id', $moduleScore['module_id'] ?? null)
                    ->sortBy('completed_at');

                $selectedAttemptId = $moduleScore['attempt_id'] ?? null;
            @endphp

            <div class="final-grade-module-history">

                <h4>{{ $moduleScore['module_title'] ?? 'Modul' }}</h4>

                @if ($moduleAttempts->isEmpty())
                    <p>Belum ditemukan riwayat percobaan untuk modul ini.</p>
                @else

                    <div class="final-grade-table-wrapper">
                        <table class="final-grade-table">
                            <thead>
                                <tr>
                                    <th>Percobaan</th>
                                    <th>Waktu Selesai</th>
                                    <th>Nilai Awal</th>
                                    <th>Nilai Berlaku</th>
                                    <th>Status</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($moduleAttempts as $attempt)

                                    @php
                                        $latestAdjustment = $attempt->adjustments
                                            ->sortByDesc('id')
                                            ->first();

                                        $isVoided = $latestAdjustment
                                            && $latestAdjustment->action === 'void';

                                        $isCorrected = $latestAdjustment
                                            && $latestAdjustment->action === 'correct';

                                        $originalScore = $attempt->total_questions > 0
                                            ? ((float) $attempt->score / $attempt->total_questions) * 100
                                            : 0;

                                        $effectiveScore = $isCorrected
                                            ? (float) $latestAdjustment->corrected_score
                                            : $originalScore;

                                        $isSelected = $selectedAttemptId
                                            && (int) $selectedAttemptId === (int) $attempt->id;
                                    @endphp

                                    <tr>
                                        <td>
                                            #{{ $attempt->id }}

                                            @if ($isSelected)
                                                <br>
                                                <span class="final-grade-status approved">
                                                    Nilai Tertinggi
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $attempt->completed_at?->format('d-m-Y H:i') ?? '-' }}
                                        </td>

                                        <td>
                                            {{ number_format($originalScore, 2) }}
                                        </td>

                                        <td>
                                            @if ($isVoided)
                                                -
                                            @else
                                                <strong>
                                                    {{ number_format($effectiveScore, 2) }}
                                                </strong>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($isVoided)
                                                <span class="final-grade-status empty">
                                                    Dibatalkan
                                                </span>
                                            @elseif ($isCorrected)
                                                <span class="final-grade-status pending">
                                                    Dikoreksi
                                                </span>
                                            @else
                                                <span class="final-grade-status approved">
                                                    Berlaku
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($attempt->status === 'completed' && !$isVoided)

                                                <form action="{{ route('admin.quiz-attempts.correct', $attempt->id) }}"
                                                      method="POST"
                                                      class="final-grade-attempt-form">
                                                    @csrf

                                                    <label>Nilai Koreksi (0–100)</label>

                                                    <input type="number"
                                                           name="corrected_score"
                                                           min="0"
                                                           max="100"
                                                           step="0.01"
                                                           required
                                                           placeholder="Nilai baru">

                                                    <label>Alasan Koreksi</label>

                                                    <textarea name="reason"
                                                              rows="2"
                                                              minlength="5"
                                                              maxlength="1000"
                                                              required
                                                              placeholder="Alasan koreksi..."></textarea>

                                                    <button type="submit"
                                                            class="final-grade-correct-button">
                                                        Koreksi Nilai
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.quiz-attempts.void', $attempt->id) }}"
                                                      method="POST"
                                                      class="final-grade-attempt-form"
                                                      onsubmit="return confirm('Batalkan percobaan kuis ini?')">
                                                    @csrf

                                                    <label>Alasan Pembatalan</label>

                                                    <textarea name="reason"
                                                              rows="2"
                                                              minlength="5"
                                                              maxlength="1000"
                                                              required
                                                              placeholder="Alasan pembatalan..."></textarea>

                                                    <button type="submit"
                                                            class="final-grade-revoke-button">
                                                        Batalkan Percobaan
                                                    </button>
                                                </form>

                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>

                                    {{-- RIWAYAT KOREKSI --}}
                                    @foreach ($attempt->adjustments->sortBy('id') as $adjustment)
                                        <tr>
                                            <td colspan="6">
                                                <strong>
                                                    Riwayat tindakan:
                                                    {{ $adjustment->action === 'void' ? 'Pembatalan' : 'Koreksi' }}
                                                </strong>
                                                <br>

                                                Nilai sebelum tindakan:
                                                {{ number_format((float) $adjustment->original_score, 2) }}

                                                @if ($adjustment->action === 'correct')
                                                    <br>
                                                    Nilai setelah koreksi:
                                                    {{ number_format((float) $adjustment->corrected_score, 2) }}
                                                @endif

                                                <br>
                                                Alasan: {{ $adjustment->reason }}

                                                <br>
                                                Dilakukan oleh:
                                                {{ $adjustment->performedBy->name ?? '-' }}

                                                <br>
                                                Waktu:
                                                {{ $adjustment->created_at?->format('d-m-Y H:i') ?? '-' }}
                                            </td>
                                        </tr>
                                    @endforeach

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endif
            </div>

        @empty
            <p class="final-grade-empty">
                Belum ada data riwayat nilai modul.
            </p>
        @endforelse
    </div>

</div>

@endsection
