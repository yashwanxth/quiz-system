@extends('layouts.app')

@section('title', 'Create Quiz — QuizSystem')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create a New Quiz</h1>
        <p class="text-gray-500 mt-1 text-sm">Build your quiz with multiple question types.</p>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 mb-6">
            <p class="font-semibold mb-2">Please fix the following errors:</p>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('quizzes.store') }}"
          enctype="multipart/form-data"
          x-data="quizBuilder()"
          @submit.prevent="submitForm">

        @csrf

        {{-- ── Quiz Meta ──────────────────────────────────────────────── --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="font-bold text-gray-800 mb-4">Quiz Details</h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           placeholder="e.g. General Knowledge Quiz"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                  text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                  outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Description
                    </label>
                    <textarea name="description" rows="3"
                              placeholder="What is this quiz about?"
                              class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                     text-sm focus:ring-2 focus:ring-indigo-500
                                     focus:border-indigo-500 outline-none transition
                                     resize-none">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        {{-- ── Questions ──────────────────────────────────────────────── --}}
        <div class="space-y-5 mb-6">
            <template x-for="(question, qi) in questions" :key="question.uid">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                    {{-- Question Header --}}
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-gray-800 text-base"
                            x-text="`Question ${qi + 1}`"></h3>
                        <button type="button" @click="removeQuestion(qi)"
                                x-show="questions.length > 1"
                                class="text-red-400 hover:text-red-600 transition p-1 rounded-lg
                                       hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0
                                         01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0
                                         00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Question Type --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Question Type <span class="text-red-500">*</span>
                        </label>
                        <select :name="`questions[${qi}][type]`"
                                x-model="question.type"
                                @change="onTypeChange(question)"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                       text-sm focus:ring-2 focus:ring-indigo-500
                                       focus:border-indigo-500 outline-none transition bg-white">
                            <option value="">— Select type —</option>
                            <option value="binary">Binary (Yes / No)</option>
                            <option value="single_choice">Single Choice</option>
                            <option value="multiple_choice">Multiple Choice</option>
                            <option value="number_input">Number Input</option>
                            <option value="text_input">Text Input</option>
                        </select>
                    </div>

                    {{-- Question Body --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Question Body <span class="text-red-500">*</span>
                            <span class="text-gray-400 font-normal">(HTML supported)</span>
                        </label>
                        <textarea :name="`questions[${qi}][body]`"
                                  x-model="question.body"
                                  rows="3"
                                  placeholder="Write your question here…"
                                  class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                         text-sm focus:ring-2 focus:ring-indigo-500
                                         focus:border-indigo-500 outline-none transition resize-none"
                                  required></textarea>
                    </div>

                    {{-- Marks --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Marks
                        </label>
                        <input type="number" :name="`questions[${qi}][marks]`"
                               x-model="question.marks"
                               min="0" step="0.5" value="1"
                               class="w-28 border border-gray-300 rounded-xl px-4 py-2.5
                                      text-sm focus:ring-2 focus:ring-indigo-500
                                      focus:border-indigo-500 outline-none transition">
                    </div>

                    {{-- Image Upload --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Attach Image <span class="text-gray-400 font-normal">(optional)</span>
                        </label>
                        <input type="file" :name="`questions[${qi}][image]`"
                               accept="image/*"
                               @change="previewImage($event, question)"
                               class="block w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4 file:rounded-lg
                                      file:border-0 file:text-sm file:font-semibold
                                      file:bg-indigo-50 file:text-indigo-700
                                      hover:file:bg-indigo-100 transition">
                        <img x-show="question.imagePreview" :src="question.imagePreview"
                             class="mt-2 h-28 rounded-xl object-cover border border-gray-200"
                             x-cloak>
                    </div>

                    {{-- Video URL --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Video URL <span class="text-gray-400 font-normal">(YouTube, optional)</span>
                        </label>
                        <input type="url" :name="`questions[${qi}][video_url]`"
                               x-model="question.videoUrl"
                               placeholder="https://www.youtube.com/watch?v=..."
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5
                                      text-sm focus:ring-2 focus:ring-indigo-500
                                      focus:border-indigo-500 outline-none transition">
                    </div>

                    {{-- ── Correct Answer (input types) ──────────────── --}}
                    <template x-if="isInputType(question.type)">
                        <div class="mb-5 bg-yellow-50 border border-yellow-200
                                    rounded-xl p-4">
                            <label class="block text-sm font-semibold text-yellow-800 mb-1">
                                Correct Answer <span class="text-red-500">*</span>
                            </label>
                            <input :type="question.type === 'number_input' ? 'number' : 'text'"
                                   :name="`questions[${qi}][correct_answer]`"
                                   x-model="question.correctAnswer"
                                   placeholder="Enter the correct answer…"
                                   class="w-full border border-yellow-300 rounded-lg px-4
                                          py-2.5 text-sm focus:ring-2 focus:ring-yellow-400
                                          focus:border-yellow-400 outline-none bg-white"
                                   required>
                            <p class="text-xs text-yellow-600 mt-1.5">
                                For text answers, matching is case-insensitive.
                            </p>
                        </div>
                    </template>

                    {{-- ── Options (choice types) ────────────────────── --}}
                    <template x-if="isChoiceType(question.type)">
                        <div class="mt-2">
                            <div class="flex items-center justify-between mb-3">
                                <label class="text-sm font-semibold text-gray-700">
                                    Options
                                    <span x-show="question.type === 'binary'"
                                          class="text-gray-400 font-normal">(Yes / No)</span>
                                </label>
                                <button type="button"
                                        @click="addOption(question)"
                                        x-show="question.type !== 'binary'"
                                        class="text-xs bg-indigo-50 text-indigo-700
                                               hover:bg-indigo-100 px-3 py-1.5 rounded-lg
                                               font-semibold transition">
                                    + Add Option
                                </button>
                            </div>

                            <div class="space-y-3">
                                <template x-for="(option, oi) in question.options" :key="option.uid">
                                    <div class="flex items-start gap-3 bg-gray-50
                                                border border-gray-200 rounded-xl p-3">

                                        {{-- Correct Checkbox / Radio --}}
                                        <div class="pt-2.5">
                                            <template x-if="question.type === 'multiple_choice'">
                                                <input type="checkbox"
                                                       :name="`questions[${qi}][options][${oi}][is_correct]`"
                                                       value="1"
                                                       x-model="option.isCorrect"
                                                       class="w-4 h-4 text-indigo-600 rounded
                                                              focus:ring-indigo-500">
                                            </template>
                                            <template x-if="question.type !== 'multiple_choice'">
                                                <input type="radio"
                                                       :name="`correctFor_${question.uid}`"
                                                       :value="oi"
                                                       @change="setCorrectOption(question, oi)"
                                                       :checked="option.isCorrect"
                                                       class="w-4 h-4 text-indigo-600
                                                              focus:ring-indigo-500">
                                            </template>
                                            {{-- hidden field to transmit is_correct --}}
                                            <input type="hidden"
                                                   :name="`questions[${qi}][options][${oi}][is_correct]`"
                                                   :value="option.isCorrect ? '1' : '0'">
                                        </div>

                                        <div class="flex-1 space-y-2">
                                            {{-- Option text --}}
                                            <input type="text"
                                                   :name="`questions[${qi}][options][${oi}][text]`"
                                                   x-model="option.text"
                                                   :placeholder="`Option ${oi + 1} text`"
                                                   class="w-full border border-gray-300 rounded-lg
                                                          px-3 py-2 text-sm focus:ring-2
                                                          focus:ring-indigo-500 focus:border-indigo-500
                                                          outline-none bg-white">

                                            {{-- Option image --}}
                                            <input type="file"
                                                   :name="`questions[${qi}][options][${oi}][image]`"
                                                   accept="image/*"
                                                   @change="previewOptionImage($event, option)"
                                                   class="block w-full text-xs text-gray-500
                                                          file:mr-3 file:py-1.5 file:px-3
                                                          file:rounded-lg file:border-0
                                                          file:text-xs file:font-semibold
                                                          file:bg-indigo-50 file:text-indigo-700
                                                          hover:file:bg-indigo-100 transition">
                                            <img x-show="option.imagePreview"
                                                 :src="option.imagePreview"
                                                 class="h-16 rounded-lg object-cover
                                                        border border-gray-200"
                                                 x-cloak>
                                        </div>

                                        {{-- Remove option --}}
                                        <button type="button"
                                                @click="removeOption(question, oi)"
                                                x-show="question.type !== 'binary' && question.options.length > 2"
                                                class="text-red-400 hover:text-red-600 transition
                                                       p-1 mt-1.5 rounded-lg hover:bg-red-50 shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                <template x-if="question.type === 'multiple_choice'">
                                    <span>Check all correct options.</span>
                                </template>
                                <template x-if="question.type !== 'multiple_choice'">
                                    <span>Select the radio button next to the correct option.</span>
                                </template>
                            </p>
                        </div>
                    </template>

                </div>
            </template>
        </div>

        {{-- Add Question --}}
        <div class="mb-6">
            <button type="button" @click="addQuestion"
                    class="w-full border-2 border-dashed border-indigo-300 hover:border-indigo-500
                           text-indigo-600 hover:text-indigo-800 font-semibold py-3.5
                           rounded-2xl transition flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M12 4v16m8-8H4"/>
                </svg>
                Add Question
            </button>
        </div>

        {{-- Submit --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('quizzes.index') }}"
               class="text-gray-500 hover:text-gray-700 text-sm font-medium">
                ← Back
            </a>
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold
                           px-8 py-3 rounded-xl shadow-sm transition">
                Create Quiz
            </button>
        </div>

    </form>
</div>

@endsection

@push('scripts')
<script>
let _uid = 0;
const uid = () => ++_uid;

function defaultOptions(type) {
    if (type === 'binary') {
        return [
            { uid: uid(), text: 'Yes', isCorrect: true,  imagePreview: null },
            { uid: uid(), text: 'No',  isCorrect: false, imagePreview: null },
        ];
    }
    return [
        { uid: uid(), text: '', isCorrect: true,  imagePreview: null },
        { uid: uid(), text: '', isCorrect: false, imagePreview: null },
    ];
}

function newQuestion() {
    return {
        uid: uid(),
        type: 'single_choice',
        body: '',
        marks: 1,
        correctAnswer: '',
        videoUrl: '',
        imagePreview: null,
        options: defaultOptions('single_choice'),
    };
}

function quizBuilder() {
    return {
        questions: [newQuestion()],

        isChoiceType(type) {
            return ['binary','single_choice','multiple_choice'].includes(type);
        },
        isInputType(type) {
            return ['number_input','text_input'].includes(type);
        },

        addQuestion() {
            this.questions.push(newQuestion());
        },
        removeQuestion(qi) {
            this.questions.splice(qi, 1);
        },

        onTypeChange(question) {
            question.correctAnswer = '';
            if (this.isChoiceType(question.type)) {
                question.options = defaultOptions(question.type);
            }
        },

        addOption(question) {
            question.options.push({ uid: uid(), text: '', isCorrect: false, imagePreview: null });
        },
        removeOption(question, oi) {
            if (question.options.length > 2) {
                question.options.splice(oi, 1);
                // Ensure at least one correct option remains for non-multiple-choice
                if (question.type !== 'multiple_choice') {
                    const hasCorrect = question.options.some(o => o.isCorrect);
                    if (!hasCorrect) question.options[0].isCorrect = true;
                }
            }
        },
        setCorrectOption(question, correctIdx) {
            question.options.forEach((o, i) => { o.isCorrect = (i === correctIdx); });
        },

        previewImage(event, question) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { question.imagePreview = e.target.result; };
                reader.readAsDataURL(file);
            }
        },
        previewOptionImage(event, option) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { option.imagePreview = e.target.result; };
                reader.readAsDataURL(file);
            }
        },

        submitForm() {
            // Use native form submit so file inputs are included in multipart
            this.$el.submit();
        }
    };
}
</script>
@endpush
