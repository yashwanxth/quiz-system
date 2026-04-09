<?php

namespace App\Http\Requests;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authentication not required per assignment spec
    }

    public function rules(): array
    {
        $types       = array_keys(Question::TYPES);
        $choiceTypes = Question::CHOICE_TYPES;
        $inputTypes  = Question::INPUT_TYPES;

        return [
            // ── Quiz fields ────────────────────────────────────────────────
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            // ── Questions ──────────────────────────────────────────────────
            'questions'                 => ['required', 'array', 'min:1'],
            'questions.*.type'          => ['required', Rule::in($types)],
            'questions.*.body'          => ['required', 'string'],
            'questions.*.image'         => ['nullable', 'image', 'max:5120'],    // 5 MB
            'questions.*.video_url'     => ['nullable', 'url', 'max:500'],
            'questions.*.marks'         => ['nullable', 'numeric', 'min:0'],

            // Correct answer for input-type questions
            'questions.*.correct_answer' => [
                'nullable',
                'string',
                'max:1000',
            ],

            // ── Options (for choice-based questions) ───────────────────────
            'questions.*.options'              => ['nullable', 'array'],
            'questions.*.options.*.text'       => ['nullable', 'string', 'max:1000'],
            'questions.*.options.*.image'      => ['nullable', 'image', 'max:5120'],
            'questions.*.options.*.is_correct' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'              => 'A quiz title is required.',
            'questions.required'          => 'Add at least one question.',
            'questions.*.type.required'   => 'Each question must have a type.',
            'questions.*.type.in'         => 'Invalid question type selected.',
            'questions.*.body.required'   => 'Each question must have a body.',
            'questions.*.image.image'     => 'Question media must be a valid image file.',
            'questions.*.image.max'       => 'Question image may not exceed 5 MB.',
            'questions.*.options.*.image.image' => 'Option image must be a valid image file.',
            'questions.*.options.*.image.max'   => 'Option image may not exceed 5 MB.',
        ];
    }

    /**
     * Apply extra business validation after standard rules pass.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            foreach ((array) $this->input('questions', []) as $i => $q) {
                $type = $q['type'] ?? null;

                if (in_array($type, Question::CHOICE_TYPES, true)) {
                    // Choice questions must have at least 2 options
                    $options = $q['options'] ?? [];
                    if (count($options) < 2) {
                        $v->errors()->add(
                            "questions.{$i}.options",
                            'Choice questions must have at least 2 options.'
                        );
                    }

                    // For binary/single_choice exactly one must be correct
                    if (in_array($type, ['binary', 'single_choice'], true)) {
                        $correct = collect($options)->filter(fn ($o) => ! empty($o['is_correct']))->count();
                        if ($correct !== 1) {
                            $v->errors()->add(
                                "questions.{$i}.options",
                                'Binary and single-choice questions must have exactly one correct option.'
                            );
                        }
                    }

                    // For multiple_choice at least one must be correct
                    if ($type === 'multiple_choice') {
                        $correct = collect($options)->filter(fn ($o) => ! empty($o['is_correct']))->count();
                        if ($correct < 1) {
                            $v->errors()->add(
                                "questions.{$i}.options",
                                'Multiple-choice questions must have at least one correct option.'
                            );
                        }
                    }
                }

                if (in_array($type, Question::INPUT_TYPES, true)) {
                    // Input questions must have a correct_answer
                    if (empty($q['correct_answer'])) {
                        $v->errors()->add(
                            "questions.{$i}.correct_answer",
                            'Input questions require a correct answer.'
                        );
                    }

                    // Number input must actually be numeric
                    if ($type === 'number_input' && ! empty($q['correct_answer']) && ! is_numeric($q['correct_answer'])) {
                        $v->errors()->add(
                            "questions.{$i}.correct_answer",
                            'The correct answer for a number question must be numeric.'
                        );
                    }
                }
            }
        });
    }
}
