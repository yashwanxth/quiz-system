<?php

namespace App\Quiz\Evaluation\Evaluators;

use App\Models\Question;
use App\Quiz\Evaluation\Contracts\QuestionEvaluatorInterface;

/**
 * Evaluates Number-Input questions.
 *
 * The correct answer is stored in questions.correct_answer as a numeric string.
 * Comparison uses a small epsilon to handle floating-point answers gracefully.
 */
class NumberInputEvaluator implements QuestionEvaluatorInterface
{
    private const EPSILON = 1e-9;

    public function supports(): array
    {
        return ['number_input'];
    }

    public function evaluate(Question $question, mixed $submitted): float
    {
        $submittedStr = trim((string) $submitted);

        if ($submittedStr === '' || ! is_numeric($submittedStr)) {
            return 0;
        }

        $correctStr = trim((string) ($question->correct_answer ?? ''));

        if ($correctStr === '' || ! is_numeric($correctStr)) {
            return 0;
        }

        $diff = abs((float) $submittedStr - (float) $correctStr);

        return $diff < self::EPSILON
            ? (float) $question->marks
            : 0;
    }
}
