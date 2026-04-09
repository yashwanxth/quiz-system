<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    /**
     * Total possible marks for this quiz (sum of all question marks).
     */
    public function getTotalMarksAttribute(): float
    {
        return (float) $this->questions->sum('marks');
    }

    /**
     * Total number of questions.
     */
    public function getQuestionCountAttribute(): int
    {
        return $this->questions->count();
    }
}
