<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizAttemptTest extends TestCase
{
    use RefreshDatabase;

    private Quiz $quiz;

    protected function setUp(): void
    {
        parent::setUp();

        // Build a quiz with all 5 question types
        $this->quiz = Quiz::create(['title' => 'Full Test Quiz', 'description' => '']);

        // Binary
        $binary = $this->quiz->questions()->create([
            'type' => 'binary', 'body' => 'Binary Q', 'marks' => 1, 'order' => 1,
        ]);
        $binary->options()->createMany([
            ['text' => 'Yes', 'is_correct' => true,  'order' => 1],
            ['text' => 'No',  'is_correct' => false, 'order' => 2],
        ]);

        // Single Choice
        $single = $this->quiz->questions()->create([
            'type' => 'single_choice', 'body' => 'Single Q', 'marks' => 2, 'order' => 2,
        ]);
        $single->options()->createMany([
            ['text' => 'A', 'is_correct' => false, 'order' => 1],
            ['text' => 'B', 'is_correct' => true,  'order' => 2],
        ]);

        // Multiple Choice
        $multi = $this->quiz->questions()->create([
            'type' => 'multiple_choice', 'body' => 'Multi Q', 'marks' => 3, 'order' => 3,
        ]);
        $multi->options()->createMany([
            ['text' => 'X', 'is_correct' => true,  'order' => 1],
            ['text' => 'Y', 'is_correct' => true,  'order' => 2],
            ['text' => 'Z', 'is_correct' => false, 'order' => 3],
        ]);

        // Number Input
        $this->quiz->questions()->create([
            'type' => 'number_input', 'body' => 'Number Q',
            'marks' => 1, 'order' => 4, 'correct_answer' => '42',
        ]);

        // Text Input
        $this->quiz->questions()->create([
            'type' => 'text_input', 'body' => 'Text Q',
            'marks' => 2, 'order' => 5, 'correct_answer' => 'paris',
        ]);
    }

    public function test_can_start_attempt(): void
    {
        $this->post(route('quizzes.start', $this->quiz))
            ->assertRedirect();

        $this->assertDatabaseHas('attempts', ['quiz_id' => $this->quiz->id]);
    }

    public function test_take_page_loads(): void
    {
        $attempt = Attempt::create([
            'quiz_id'    => $this->quiz->id,
            'started_at' => now(),
            'total_score' => 0,
        ]);

        $this->get(route('attempts.take', $attempt))->assertOk();
    }

    public function test_full_correct_submission_scores_max(): void
    {
        $attempt = Attempt::create([
            'quiz_id'    => $this->quiz->id,
            'started_at' => now(),
            'total_score' => 0,
        ]);

        $questions = $this->quiz->questions()->with('options')->get();
        $binary   = $questions->firstWhere('type', 'binary');
        $single   = $questions->firstWhere('type', 'single_choice');
        $multi    = $questions->firstWhere('type', 'multiple_choice');
        $number   = $questions->firstWhere('type', 'number_input');
        $text     = $questions->firstWhere('type', 'text_input');

        $correctOptionBinary = $binary->options->firstWhere('is_correct', true);
        $correctOptionSingle = $single->options->firstWhere('is_correct', true);
        $correctMultiIds     = $multi->options->where('is_correct', true)->pluck('id')->toArray();

        $this->post(route('attempts.submit', $attempt), [
            'answers' => [
                $binary->id  => $correctOptionBinary->id,
                $single->id  => $correctOptionSingle->id,
                $multi->id   => $correctMultiIds,
                $number->id  => '42',
                $text->id    => 'Paris',  // case-insensitive match
            ],
        ])->assertRedirect(route('attempts.result', $attempt));

        $attempt->refresh();

        // 1 + 2 + 3 + 1 + 2 = 9
        $this->assertEquals(9.0, $attempt->total_score);
        $this->assertNotNull($attempt->submitted_at);
    }

    public function test_wrong_answers_score_zero(): void
    {
        $attempt = Attempt::create([
            'quiz_id'    => $this->quiz->id,
            'started_at' => now(),
            'total_score' => 0,
        ]);

        $questions = $this->quiz->questions()->with('options')->get();
        $binary    = $questions->firstWhere('type', 'binary');
        $wrongOpt  = $binary->options->firstWhere('is_correct', false);

        $this->post(route('attempts.submit', $attempt), [
            'answers' => [
                $binary->id => $wrongOpt->id,
            ],
        ]);

        $attempt->refresh();
        $this->assertEquals(0, $attempt->answers()->where('question_id', $binary->id)->value('score_obtained'));
    }

    public function test_result_page_loads_after_submission(): void
    {
        $attempt = Attempt::create([
            'quiz_id'      => $this->quiz->id,
            'started_at'   => now(),
            'submitted_at' => now(),
            'total_score'  => 5,
        ]);

        $this->get(route('attempts.result', $attempt))->assertOk();
    }

    public function test_cannot_submit_already_submitted_attempt(): void
    {
        $attempt = Attempt::create([
            'quiz_id'      => $this->quiz->id,
            'started_at'   => now(),
            'submitted_at' => now(),
            'total_score'  => 5,
        ]);

        $this->post(route('attempts.submit', $attempt), ['answers' => []])
            ->assertForbidden();
    }
}
