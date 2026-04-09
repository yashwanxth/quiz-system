<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuizRequest;
use App\Models\Quiz;
use App\Services\AttemptService;
use App\Services\QuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function __construct(
        private readonly QuizService    $quizService,
        private readonly AttemptService $attemptService,
    ) {}

    /** List all quizzes. */
    public function index(): View
    {
        $quizzes = Quiz::withCount('questions')
            ->latest()
            ->paginate(12);

        return view('quizzes.index', compact('quizzes'));
    }

    /** Show the quiz creation form. */
    public function create(): View
    {
        return view('quizzes.create');
    }

    /** Persist a newly created quiz. */
    public function store(StoreQuizRequest $request): RedirectResponse
    {
        $quiz = $this->quizService->createQuiz($request->validated());

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Quiz created successfully!');
    }

    /** Display quiz details / start page. */
    public function show(Quiz $quiz): View
    {
        $quiz->load(['questions.options']);

        return view('quizzes.show', compact('quiz'));
    }

    /** Start a new attempt and redirect to the take-quiz page. */
    public function start(Quiz $quiz): RedirectResponse
    {
        $attempt = $this->attemptService->startAttempt($quiz);

        return redirect()->route('attempts.take', $attempt);
    }

    /** Delete a quiz and its media. */
    public function destroy(Quiz $quiz): RedirectResponse
    {
        $this->quizService->deleteQuiz($quiz);

        return redirect()
            ->route('quizzes.index')
            ->with('success', 'Quiz deleted.');
    }
}
