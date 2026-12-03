<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'module_id',
        'module_practice_id',
        'question_text',
        'explanation',
        'version_group_id',
        'version_number',
        'is_active',
        'archived_at',
        'submission_token',
    ];

    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'is_active' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function practice(): BelongsTo
    {
        return $this->belongsTo(ModulePractice::class, 'module_practice_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function quizAnswers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(
            Question::class,
            'version_group_id',
            'version_group_id'
        )->orderBy('version_number');
    }

    public function attemptSnapshots(): HasMany
    {
        return $this->hasMany(QuizAttemptQuestion::class);
    }
}
