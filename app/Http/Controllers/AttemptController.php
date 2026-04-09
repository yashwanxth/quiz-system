<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitAttemptRequest;
use App\Models\Attempt;
use App\Services\AttemptService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AttemptController extends Controller
{
    public function __construct(
        private readonly AttemptService $attemptService,
    ) {}

    /**
     * Show the quiz attempt page (take the quiz).
     */
    public function take(Attempt $attempt): View|RedirectResponse
    {
        if ($attempt->isSubmitted()) {
            return redirect()
                ->route('attempts.result', $attempt)
                ->with('info', 'This attempt has already been submitted.');
        }

        $attempt->load(['quiz.questions.options']);

        return view('attempts.take', compact('attempt'));
    }

    /**
     * Submit the attempt: evaluate, persist, redirect to results.
     */
    public function submit(SubmitAttemptRequest $request, Attempt $attempt): RedirectResponse
    {
        $submittedAnswers = $request->input('answers', []);

        $attempt = $this->attemptService->submitAttempt($attempt, $submittedAnswers);

        return redirect()
            ->route('attempts.result', $attempt)
            ->with('success', 'Quiz submitted! Here are your results.');
    }

    /**
     * Display the result of a submitted attempt.
     */
    public function result(Attempt $attempt): View|RedirectResponse
    {
        if (! $attempt->isSubmitted()) {
            return redirect()
                ->route('attempts.take', $attempt)
                ->with('info', 'Please submit the quiz first.');
        }

        $attempt->load([
            'quiz.questions.options',
            'answers.question.options',
        ]);

        return view('attempts.result', compact('attempt'));
    }
}
