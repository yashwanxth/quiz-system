<?php

namespace Tests\Unit\Evaluation;

use App\Models\Question;
use App\Quiz\Evaluation\EvaluatorFactory;
use App\Quiz\Evaluation\Evaluators\BinaryEvaluator;
use App\Quiz\Evaluation\Evaluators\MultipleChoiceEvaluator;
use App\Quiz\Evaluation\Evaluators\NumberInputEvaluator;
use App\Quiz\Evaluation\Evaluators\SingleChoiceEvaluator;
use App\Quiz\Evaluation\Evaluators\TextInputEvaluator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class EvaluatorFactoryTest extends TestCase
{
    private EvaluatorFactory $factory;

    protected function setUp(): void
    {
        $this->factory = new EvaluatorFactory();
    }

    public function test_resolves_binary_evaluator(): void
    {
        $this->assertInstanceOf(BinaryEvaluator::class, $this->factory->make('binary'));
    }

    public function test_resolves_single_choice_evaluator(): void
    {
        $this->assertInstanceOf(SingleChoiceEvaluator::class, $this->factory->make('single_choice'));
    }

    public function test_resolves_multiple_choice_evaluator(): void
    {
        $this->assertInstanceOf(MultipleChoiceEvaluator::class, $this->factory->make('multiple_choice'));
    }

    public function test_resolves_number_input_evaluator(): void
    {
        $this->assertInstanceOf(NumberInputEvaluator::class, $this->factory->make('number_input'));
    }

    public function test_resolves_text_input_evaluator(): void
    {
        $this->assertInstanceOf(TextInputEvaluator::class, $this->factory->make('text_input'));
    }

    public function test_throws_for_unknown_type(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->factory->make('unknown_type');
    }

    public function test_all_question_type_constants_have_evaluators(): void
    {
        foreach (array_keys(Question::TYPES) as $type) {
            $evaluator = $this->factory->make($type);
            $this->assertContains($type, $evaluator->supports(),
                "EvaluatorFactory resolved wrong evaluator for type [{$type}]");
        }
    }
}
