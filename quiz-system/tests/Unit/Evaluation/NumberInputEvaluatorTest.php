<?php

namespace Tests\Unit\Evaluation;

use App\Models\Question;
use App\Quiz\Evaluation\Evaluators\NumberInputEvaluator;
use PHPUnit\Framework\TestCase;

class NumberInputEvaluatorTest extends TestCase
{
    private NumberInputEvaluator $evaluator;

    protected function setUp(): void
    {
        $this->evaluator = new NumberInputEvaluator();
    }

    public function test_exact_integer_match(): void
    {
        $q = $this->makeQuestion(marks: 2, correct: '8');
        $this->assertEquals(2.0, $this->evaluator->evaluate($q, '8'));
    }

    public function test_float_within_epsilon(): void
    {
        $q = $this->makeQuestion(marks: 1, correct: '3.14');
        $this->assertEquals(1.0, $this->evaluator->evaluate($q, '3.14'));
    }

    public function test_wrong_number_returns_zero(): void
    {
        $q = $this->makeQuestion(marks: 1, correct: '8');
        $this->assertEquals(0, $this->evaluator->evaluate($q, '9'));
    }

    public function test_non_numeric_submission_returns_zero(): void
    {
        $q = $this->makeQuestion(marks: 1, correct: '8');
        $this->assertEquals(0, $this->evaluator->evaluate($q, 'eight'));
    }

    public function test_empty_submission_returns_zero(): void
    {
        $q = $this->makeQuestion(marks: 1, correct: '8');
        $this->assertEquals(0, $this->evaluator->evaluate($q, ''));
        $this->assertEquals(0, $this->evaluator->evaluate($q, null));
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function makeQuestion(float $marks, string $correct): Question
    {
        $q = $this->createMock(Question::class);
        $q->marks = $marks;
        $q->correct_answer = $correct;
        $q->method('__get')->willReturnCallback(fn ($k) => match($k) {
            'marks'          => $marks,
            'correct_answer' => $correct,
            default          => null,
        });
        return $q;
    }
}
