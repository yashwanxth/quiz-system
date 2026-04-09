<?php

namespace Tests\Unit\Evaluation;

use App\Models\Question;
use App\Quiz\Evaluation\Evaluators\TextInputEvaluator;
use PHPUnit\Framework\TestCase;

class TextInputEvaluatorTest extends TestCase
{
    private TextInputEvaluator $evaluator;

    protected function setUp(): void
    {
        $this->evaluator = new TextInputEvaluator();
    }

    public function test_exact_match_returns_full_marks(): void
    {
        $q = $this->makeQuestion(marks: 2, correct: 'paris');
        $this->assertEquals(2.0, $this->evaluator->evaluate($q, 'paris'));
    }

    public function test_case_insensitive_match(): void
    {
        $q = $this->makeQuestion(marks: 2, correct: 'paris');
        $this->assertEquals(2.0, $this->evaluator->evaluate($q, 'Paris'));
        $this->assertEquals(2.0, $this->evaluator->evaluate($q, 'PARIS'));
    }

    public function test_trimmed_match(): void
    {
        $q = $this->makeQuestion(marks: 1, correct: 'paris');
        $this->assertEquals(1.0, $this->evaluator->evaluate($q, '  paris  '));
    }

    public function test_wrong_answer_returns_zero(): void
    {
        $q = $this->makeQuestion(marks: 1, correct: 'paris');
        $this->assertEquals(0, $this->evaluator->evaluate($q, 'berlin'));
    }

    public function test_empty_submission_returns_zero(): void
    {
        $q = $this->makeQuestion(marks: 1, correct: 'paris');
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
