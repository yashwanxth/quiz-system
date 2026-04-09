<?php

namespace App\Http\Requests;

use App\Models\Attempt;
use Illuminate\Foundation\Http\FormRequest;

class SubmitAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Attempt $attempt */
        $attempt = $this->route('attempt');

        // Prevent double-submission
        return $attempt && ! $attempt->isSubmitted();
    }

    public function rules(): array
    {
        return [
            'answers'   => ['nullable', 'array'],
            'answers.*' => ['nullable'],   // scalar or array; structural validation below
        ];
    }

    public function messages(): array
    {
        return [
            'answers.array' => 'Answers must be submitted as a collection.',
        ];
    }
}
