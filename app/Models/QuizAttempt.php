<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QuizAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'module_id',
        'module_practice_id',
        'score',
        'total_questions',
        'started_at',
        'completed_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'total_questions' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'status' => 'string',
        ];
    }

    public function practice(): BelongsTo
    {
        return $this->belongsTo(ModulePractice::class, 'module_practice_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(
            QuizAttemptAdjustment::class,
            'quiz_attempt_id'
        );
    }

    public function latestAdjustment(): HasOne
    {
        return $this->hasOne(
            QuizAttemptAdjustment::class,
            'quiz_attempt_id'
        )->latestOfMany();
    }

    public function questionSnapshots(): HasMany
    {
        return $this->hasMany(QuizAttemptQuestion::class);
    }
}
