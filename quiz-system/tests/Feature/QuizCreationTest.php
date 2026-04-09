<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_quiz_index_loads(): void
    {
        $this->get(route('quizzes.index'))->assertOk();
    }

    public function test_quiz_creation_form_loads(): void
    {
        $this->get(route('quizzes.create'))->assertOk();
    }

    public function test_can_create_quiz_with_binary_question(): void
    {
        $response = $this->post(route('quizzes.store'), [
            'title'       => 'Test Quiz',
            'description' => 'A test quiz.',
            'questions'   => [
                [
                    'type'  => 'binary',
                    'body'  => 'Is water wet?',
                    'marks' => 1,
                    'options' => [
                        ['text' => 'Yes', 'is_correct' => '1'],
                        ['text' => 'No',  'is_correct' => '0'],
                    ],
                ],
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('quizzes', ['title' => 'Test Quiz']);
        $this->assertDatabaseHas('questions', ['type' => 'binary', 'body' => 'Is water wet?']);
        $this->assertDatabaseHas('options', ['text' => 'Yes', 'is_correct' => 1]);
    }

    public function test_can_create_quiz_with_text_input_question(): void
    {
        $this->post(route('quizzes.store'), [
            'title'     => 'Text Quiz',
            'questions' => [
                [
                    'type'           => 'text_input',
                    'body'           => 'Capital of France?',
                    'marks'          => 2,
                    'correct_answer' => 'paris',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('questions', [
            'type'           => 'text_input',
            'correct_answer' => 'paris',
        ]);
    }

    public function test_validation_fails_without_title(): void
    {
        $this->post(route('quizzes.store'), [
            'questions' => [
                ['type' => 'text_input', 'body' => 'Q?', 'correct_answer' => 'a'],
            ],
        ])->assertSessionHasErrors('title');
    }

    public function test_validation_fails_when_binary_has_no_correct_option(): void
    {
        $this->post(route('quizzes.store'), [
            'title'     => 'Q',
            'questions' => [
                [
                    'type'    => 'binary',
                    'body'    => 'Q?',
                    'marks'   => 1,
                    'options' => [
                        ['text' => 'Yes', 'is_correct' => '0'],
                        ['text' => 'No',  'is_correct' => '0'],
                    ],
                ],
            ],
        ])->assertSessionHasErrors();
    }
}
