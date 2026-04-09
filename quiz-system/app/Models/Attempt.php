<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'started_at',
        'submitted_at',
        'total_score',
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'submitted_at' => 'datetime',
        'total_score'  => 'float',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }

    /**
     * Percentage score (0 – 100).
     */
    public function getScorePercentageAttribute(): float
    {
        $totalMarks = $this->quiz->total_marks;

        if ($totalMarks <= 0) {
            return 0;
        }

        return round(($this->total_score / $totalMarks) * 100, 2);
    }
}
