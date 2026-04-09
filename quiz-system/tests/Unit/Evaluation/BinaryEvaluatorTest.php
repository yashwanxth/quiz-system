<?php

namespace Tests\Unit\Evaluation;

use App\Models\Option;
use App\Models\Question;
use App\Quiz\Evaluation\Evaluators\BinaryEvaluator;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\TestCase;

class BinaryEvaluatorTest extends TestCase
{
    private BinaryEvaluator $evaluator;

    protected function setUp(): void
    {
        $this->evaluator = new BinaryEvaluator();
    }

    public function test_supports_binary_type(): void
    {
        $this->assertContains('binary', $this->evaluator->supports());
    }

    public function test_correct_option_selected_returns_full_marks(): void
    {
        $question = $this->makeQuestion(marks: 1, correctOptionId: 10);
        $this->assertEquals(1.0, $this->evaluator->evaluate($question, 10));
    }

    public function test_wrong_option_returns_zero(): void
    {
        $question = $this->makeQuestion(marks: 2, correctOptionId: 10);
        $this->assertEquals(0, $this->evaluator->evaluate($question, 99));
    }

    public function test_empty_submission_returns_zero(): void
    {
        $question = $this->makeQuestion(marks: 1, correctOptionId: 10);
        $this->assertEquals(0, $this->evaluator->evaluate($question, null));
        $this->assertEquals(0, $this->evaluator->evaluate($question, ''));
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function makeQuestion(float $marks, int $correctOptionId): Question
    {
        $question = $this->createMock(Question::class);
        $question->marks = $marks;

        $correctOption = $this->createMock(Option::class);
        $correctOption->id = $correctOptionId;
        $correctOption->is_correct = true;

        $options = new Collection([$correctOption]);

        $question->method('__get')->willReturnCallback(function ($key) use ($options) {
            return match ($key) {
                'options' => $options,
                default   => null,
            };
        });

        return $question;
    }
}
