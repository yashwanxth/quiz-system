<?php

namespace Tests\Unit\Evaluation;

use App\Models\Option;
use App\Models\Question;
use App\Quiz\Evaluation\Evaluators\MultipleChoiceEvaluator;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\TestCase;

class MultipleChoiceEvaluatorTest extends TestCase
{
    private MultipleChoiceEvaluator $evaluator;

    protected function setUp(): void
    {
        $this->evaluator = new MultipleChoiceEvaluator();
    }

    public function test_supports_multiple_choice(): void
    {
        $this->assertContains('multiple_choice', $this->evaluator->supports());
    }

    public function test_exact_correct_set_returns_full_marks(): void
    {
        $question = $this->makeQuestion(marks: 3, correctIds: [1, 2, 3]);
        $this->assertEquals(3.0, $this->evaluator->evaluate($question, [1, 2, 3]));
    }

    public function test_correct_set_in_different_order_returns_full_marks(): void
    {
        $question = $this->makeQuestion(marks: 3, correctIds: [1, 2, 3]);
        $this->assertEquals(3.0, $this->evaluator->evaluate($question, [3, 1, 2]));
    }

    public function test_partial_selection_returns_zero(): void
    {
        $question = $this->makeQuestion(marks: 3, correctIds: [1, 2, 3]);
        $this->assertEquals(0, $this->evaluator->evaluate($question, [1, 2]));
    }

    public function test_extra_wrong_option_returns_zero(): void
    {
        $question = $this->makeQuestion(marks: 3, correctIds: [1, 2]);
        $this->assertEquals(0, $this->evaluator->evaluate($question, [1, 2, 99]));
    }

    public function test_empty_submission_returns_zero(): void
    {
        $question = $this->makeQuestion(marks: 3, correctIds: [1, 2]);
        $this->assertEquals(0, $this->evaluator->evaluate($question, []));
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function makeQuestion(float $marks, array $correctIds): Question
    {
        $question = $this->createMock(Question::class);
        $question->marks = $marks;

        $options = new Collection(array_map(function (int $id) {
            $opt = $this->createMock(Option::class);
            $opt->id = $id;
            $opt->is_correct = true;
            return $opt;
        }, $correctIds));

        $question->method('__get')->willReturnCallback(fn ($k) => $k === 'options' ? $options : null);

        return $question;
    }
}
