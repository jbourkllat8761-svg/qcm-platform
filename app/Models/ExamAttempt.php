<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    protected $fillable = [
        'exam_id',
        'user_id',
        'started_at',
        'finished_at',
        'note',
        'statut',
        'auto_submitted',
        'warnings',
        'ordre_questions',
        'ordre_options',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'note' => 'decimal:2',
            'auto_submitted' => 'boolean',
            'ordre_questions' => 'array',
            'ordre_options' => 'array',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class, 'attempt_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(AttemptEvent::class, 'attempt_id');
    }
}