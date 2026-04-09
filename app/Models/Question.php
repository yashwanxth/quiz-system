<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    /**
     * All supported question types.
     * Add new types here and register a matching evaluator in EvaluatorFactory.
     */
    public const TYPES = [
        'binary'          => 'Binary (Yes / No)',
        'single_choice'   => 'Single Choice',
        'multiple_choice' => 'Multiple Choice',
        'number_input'    => 'Number Input',
        'text_input'      => 'Text Input',
    ];

    /**
     * Types that use the options table for their answers.
     */
    public const CHOICE_TYPES = ['binary', 'single_choice', 'multiple_choice'];

    /**
     * Types whose correct answer is stored in questions.correct_answer.
     */
    public const INPUT_TYPES = ['number_input', 'text_input'];

    protected $fillable = [
        'quiz_id',
        'type',
        'body',
        'image_path',
        'video_url',
        'marks',
        'order',
        'correct_answer',
    ];

    protected $casts = [
        'marks' => 'float',
        'order' => 'integer',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('order');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isChoiceType(): bool
    {
        return in_array($this->type, self::CHOICE_TYPES, true);
    }

    public function isInputType(): bool
    {
        return in_array($this->type, self::INPUT_TYPES, true);
    }

    public function getTypeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }
}
