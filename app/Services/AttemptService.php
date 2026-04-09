<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\Quiz;
use App\Quiz\Evaluation\EvaluatorFactory;
use Illuminate\Support\Facades\DB;

class AttemptService
{
    public function __construct(
        private readonly EvaluatorFactory $evaluatorFactory
    ) {}

    /**
     * Start a new attempt for a quiz.
     */
    public function startAttempt(Quiz $quiz): Attempt
    {
        return $quiz->attempts()->create([
            'started_at'  => now(),
            'total_score' => 0,
        ]);
    }

    /**
     * Submit an attempt: evaluate every answer and persist the score.
     *
     * @param  Attempt  $attempt
     * @param  array    $submittedAnswers  Keyed by question_id.
     *                                    Value is a string or array of option IDs.
     */
    public function submitAttempt(Attempt $attempt, array $submittedAnswers): Attempt
    {
        return DB::transaction(function () use ($attempt, $submittedAnswers) {
            // Load questions with their options in one query
            $questions = $attempt->quiz
                ->questions()
                ->with('options')
                ->get()
                ->keyBy('id');

            $totalScore = 0.0;

            foreach ($questions as $questionId => $question) {
                $raw       = $submittedAnswers[$questionId] ?? null;
                $normalized = $this->normalizeSubmission($question, $raw);

                $evaluator = $this->evaluatorFactory->make($question->type);
                $score     = $evaluator->evaluate($question, $this->extractForEvaluator($question, $normalized));

                $totalScore += $score;

                Answer::updateOrCreate(
                    [
                        'attempt_id'  => $attempt->id,
                        'question_id' => $questionId,
                    ],
                    [
                        'answer_value'   => $normalized,   // always stored as array
                        'score_obtained' => $score,
                    ]
                );
            }

            $attempt->update([
                'submitted_at' => now(),
                'total_score'  => $totalScore,
            ]);

            return $attempt->fresh(['quiz', 'answers.question']);
        });
    }

    // ── Private Helpers ───────────────────────────────────────────────────────

    /**
     * Normalize raw form input into a uniform array for storage.
     *
     * - Choice types  → array of option IDs (integers cast to strings)
     * - Input types   → single-element array with the string value
     */
    private function normalizeSubmission(Question $question, mixed $raw): array
    {
        if ($question->isChoiceType()) {
            if (is_array($raw)) {
                return array_values(array_filter(array_map('strval', $raw)));
            }
            return $raw !== null && $raw !== '' ? [(string) $raw] : [];
        }

        // Input types: store as single-element array
        $value = trim((string) ($raw ?? ''));
        return $value !== '' ? [$value] : [];
    }

    /**
     * Convert the normalized (array) representation back to the format
     * each evaluator expects.
     *
     * - Multiple choice  → array of IDs
     * - Binary / Single  → scalar ID string
     * - Input types      → scalar string
     */
    private function extractForEvaluator(Question $question, array $normalized): mixed
    {
        if ($question->type === 'multiple_choice') {
            return $normalized;
        }

        // Binary, single choice, and input types all take a scalar
        return $normalized[0] ?? null;
    }
}
