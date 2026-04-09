<?php

namespace App\Quiz\Evaluation\Evaluators;

use App\Models\Question;
use App\Quiz\Evaluation\Contracts\QuestionEvaluatorInterface;

/**
 * Evaluates Binary questions (Yes/No, True/False).
 * Exactly one option is marked correct; submitted value is a single option ID.
 */
class BinaryEvaluator implements QuestionEvaluatorInterface
{
    public function supports(): array
    {
        return ['binary'];
    }

    public function evaluate(Question $question, mixed $submitted): float
    {
        if (empty($submitted)) {
            return 0;
        }

        $correctOption = $question->options->firstWhere('is_correct', true);

        if (! $correctOption) {
            return 0;
        }

        return (int) $submitted === (int) $correctOption->id
            ? (float) $question->marks
            : 0;
    }
}
