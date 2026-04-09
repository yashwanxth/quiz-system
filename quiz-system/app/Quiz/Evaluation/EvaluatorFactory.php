<?php

namespace App\Quiz\Evaluation;

use App\Quiz\Evaluation\Contracts\QuestionEvaluatorInterface;
use App\Quiz\Evaluation\Evaluators\BinaryEvaluator;
use App\Quiz\Evaluation\Evaluators\MultipleChoiceEvaluator;
use App\Quiz\Evaluation\Evaluators\NumberInputEvaluator;
use App\Quiz\Evaluation\Evaluators\SingleChoiceEvaluator;
use App\Quiz\Evaluation\Evaluators\TextInputEvaluator;
use InvalidArgumentException;

/**
 * Factory that maps question types to their evaluators.
 *
 * ─────────────────────────────────────────────────
 * HOW TO ADD A NEW QUESTION TYPE
 * ─────────────────────────────────────────────────
 * 1. Create  app/Quiz/Evaluation/Evaluators/YourEvaluator.php
 *    implementing QuestionEvaluatorInterface.
 * 2. Register it in the $evaluators array below.
 * 3. Add the type string to the Question::TYPES constant.
 * 4. Done — no other files need changing.
 * ─────────────────────────────────────────────────
 */
class EvaluatorFactory
{
    /** @var QuestionEvaluatorInterface[] */
    private array $evaluators;

    public function __construct()
    {
        $this->evaluators = [
            new BinaryEvaluator(),
            new SingleChoiceEvaluator(),
            new MultipleChoiceEvaluator(),
            new NumberInputEvaluator(),
            new TextInputEvaluator(),
        ];
    }

    /**
     * Return the evaluator responsible for the given question type.
     *
     * @throws InvalidArgumentException  when the type is unregistered.
     */
    public function make(string $type): QuestionEvaluatorInterface
    {
        foreach ($this->evaluators as $evaluator) {
            if (in_array($type, $evaluator->supports(), true)) {
                return $evaluator;
            }
        }

        throw new InvalidArgumentException(
            "No evaluator registered for question type [{$type}]. "
            . "Register one in App\\Quiz\\Evaluation\\EvaluatorFactory."
        );
    }

    /**
     * Returns all registered evaluator instances (useful for discovery / testing).
     *
     * @return QuestionEvaluatorInterface[]
     */
    public function all(): array
    {
        return $this->evaluators;
    }
}
