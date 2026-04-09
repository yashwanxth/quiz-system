<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'answer_value',   // JSON-encoded: string for inputs, array of IDs for choices
        'score_obtained',
    ];

    protected $casts = [
        'answer_value'   => 'array',   // always store/retrieve as array for uniformity
        'score_obtained' => 'float',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Returns the raw scalar value (for input-type questions).
     */
    public function getScalarValue(): ?string
    {
        $val = $this->answer_value;

        if (is_array($val) && count($val) === 1) {
            return (string) reset($val);
        }

        return null;
    }

    /**
     * Returns option IDs (for choice-type questions).
     *
     * @return int[]
     */
    public function getOptionIds(): array
    {
        return array_map('intval', (array) ($this->answer_value ?? []));
    }
}
