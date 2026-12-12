<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttemptAdjustment extends Model
{
    protected $fillable = [
        'quiz_attempt_id',
        'action',
        'original_score',
        'corrected_score',
        'reason',
        'performed_by',
    ];

    protected function casts(): array
    {
        return [
            'original_score' => 'decimal:2',
            'corrected_score' => 'decimal:2',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(
            QuizAttempt::class,
            'quiz_attempt_id'
        );
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'performed_by'
        );
    }
}
