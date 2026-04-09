<?php

namespace App\Services;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class QuizService
{
    /**
     * Create a quiz along with its questions and options.
     *
     * @param  array  $data  Validated data from StoreQuizRequest.
     */
    public function createQuiz(array $data): Quiz
    {
        return DB::transaction(function () use ($data) {
            $quiz = Quiz::create([
                'title'       => $data['title'],
                'description' => $data['description'] ?? null,
            ]);

            foreach ($data['questions'] as $order => $questionData) {
                $this->createQuestion($quiz, $questionData, $order + 1);
            }

            return $quiz;
        });
    }

    /**
     * Create a single question (with its options) attached to a quiz.
     */
    private function createQuestion(Quiz $quiz, array $data, int $order): Question
    {
        $imagePath = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $imagePath = $data['image']->store('questions', 'public');
        }

        $question = $quiz->questions()->create([
            'type'           => $data['type'],
            'body'           => $data['body'],
            'image_path'     => $imagePath,
            'video_url'      => $data['video_url'] ?? null,
            'marks'          => $data['marks'] ?? 1,
            'order'          => $order,
            'correct_answer' => $data['correct_answer'] ?? null,
        ]);

        // Only choice-based types have options
        if (in_array($data['type'], Question::CHOICE_TYPES, true) && ! empty($data['options'])) {
            foreach ($data['options'] as $optOrder => $optData) {
                $this->createOption($question, $optData, $optOrder + 1);
            }
        }

        return $question;
    }

    /**
     * Create a single option for a question.
     */
    private function createOption(Question $question, array $data, int $order): Option
    {
        $imagePath = null;

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $imagePath = $data['image']->store('options', 'public');
        }

        return $question->options()->create([
            'text'       => $data['text'] ?? null,
            'image_path' => $imagePath,
            'is_correct' => (bool) ($data['is_correct'] ?? false),
            'order'      => $order,
        ]);
    }

    /**
     * Delete a quiz and clean up stored media files.
     */
    public function deleteQuiz(Quiz $quiz): void
    {
        DB::transaction(function () use ($quiz) {
            foreach ($quiz->questions as $question) {
                if ($question->image_path) {
                    Storage::disk('public')->delete($question->image_path);
                }
                foreach ($question->options as $option) {
                    if ($option->image_path) {
                        Storage::disk('public')->delete($option->image_path);
                    }
                }
            }
            $quiz->delete();
        });
    }
}
