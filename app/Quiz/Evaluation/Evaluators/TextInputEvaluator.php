<?php

namespace App\Quiz\Evaluation\Evaluators;

use App\Models\Question;
use App\Quiz\Evaluation\Contracts\QuestionEvaluatorInterface;

/**
 * Evaluates Text-Input questions.
 *
 * Matching is case-insensitive and trims surrounding whitespace.
 * The correct answer is stored in questions.correct_answer.
 *
 * For fuzzy / keyword matching extend this class or inject
 * a similarity strategy — the factory maps types to evaluators,
 * so no other files need changing.
 */
class TextInputEvaluator implements QuestionEvaluatorInterface
{
    public function supports(): array
    {
        return ['text_input'];
    }

    public function evaluate(Question $question, mixed $submitted): float
    {
        $submittedValue = mb_strtolower(trim((string) $submitted));

        if ($submittedValue === '') {
            return 0;
        }

        $correctValue = mb_strtolower(trim((string) ($question->correct_answer ?? '')));

        if ($correctValue === '') {
            return 0;
        }

        return $submittedValue === $correctValue
            ? (float) $question->marks
            : 0;
    }
}
