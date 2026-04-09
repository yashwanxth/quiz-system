<?php

namespace App\Quiz\Evaluation\Contracts;

use App\Models\Question;

/**
 * Contract for all question evaluators.
 *
 * Adding a new question type only requires:
 *   1. Creating a new class that implements this interface.
 *   2. Registering it in EvaluatorFactory.
 * No other files need to change.
 */
interface QuestionEvaluatorInterface
{
    /**
     * Returns the question type string(s) this evaluator handles.
     *
     * @return string[]
     */
    public function supports(): array;

    /**
     * Evaluate a submitted answer against the question's correct answer.
     *
     * @param  Question  $question       The question model (with options loaded).
     * @param  mixed     $submitted      Raw value from the form submission.
     * @return float                     Score earned (0 … $question->marks).
     */
    public function evaluate(Question $question, mixed $submitted): float;
}
