<?php

namespace App\Quiz\Evaluation\Evaluators;

use App\Models\Question;
use App\Quiz\Evaluation\Contracts\QuestionEvaluatorInterface;

/**
 * Evaluates Multiple-Choice questions.
 *
 * Scoring rules:
 *   - Full marks  : submitted set == correct set exactly.
 *   - Zero marks  : any wrong option selected, or no answer given.
 *
 * This "all-or-nothing" approach is the safest default and avoids
 * negative-marking complexity. Switch to partial scoring by replacing
 * the body of this method — the rest of the system is unaffected.
 */
class MultipleChoiceEvaluator implements QuestionEvaluatorInterface
{
    public function supports(): array
    {
        return ['multiple_choice'];
    }

    public function evaluate(Question $question, mixed $submitted): float
    {
        // $submitted is expected to be an array of option IDs (strings or ints)
        $submittedIds = collect((array) $submitted)
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->sort()
            ->values();

        if ($submittedIds->isEmpty()) {
            return 0;
        }

        $correctIds = $question->options
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values();

        if ($correctIds->isEmpty()) {
            return 0;
        }

        // All-or-nothing: both collections must match exactly
        return $submittedIds->toArray() === $correctIds->toArray()
            ? (float) $question->marks
            : 0;
    }
}
