@extends('layouts.app')

@section('title', 'Result — ' . $attempt->quiz->title)

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- ── Score Card ──────────────────────────────────────────────────── --}}
    @php
        $pct       = $attempt->score_percentage;
        $totalMks  = $attempt->quiz->total_marks;
        $earned    = $attempt->total_score;
        $color     = $pct >= 75 ? 'green' : ($pct >= 50 ? 'yellow' : 'red');
        $label     = $pct >= 75 ? 'Excellent!' : ($pct >= 50 ? 'Good effort!' : 'Keep practising!');
    @endphp

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8 text-center">
        <p class="text-sm font-semibold text-gray-400 uppercase tracking-widest mb-2">Your Score</p>

        <div class="inline-flex items-end gap-1 mb-1">
            <span class="text-6xl font-extrabold
                         @if($color==='green') text-green-600
                         @elseif($color==='yellow') text-yellow-500
                         @else text-red-500 @endif">
                {{ number_format($earned, 1) }}
            </span>
            <span class="text-2xl text-gray-400 mb-2">/ {{ number_format($totalMks, 1) }}</span>
        </div>

        {{-- Progress bar --}}
        <div class="w-full bg-gray-100 rounded-full h-3 mb-3 mt-4">
            <div class="h-3 rounded-full transition-all duration-700
                        @if($color==='green') bg-green-500
                        @elseif($color==='yellow') bg-yellow-400
                        @else bg-red-500 @endif"
                 style="width: {{ min($pct, 100) }}%"></div>
        </div>

        <p class="text-2xl font-bold
                  @if($color==='green') text-green-600
                  @elseif($color==='yellow') text-yellow-600
                  @else text-red-600 @endif">
            {{ $pct }}%
        </p>
        <p class="text-gray-500 mt-1 font-medium">{{ $label }}</p>

        <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-gray-100 text-sm">
            <div>
                <p class="text-gray-400">Questions</p>
                <p class="font-bold text-gray-800 text-lg">{{ $attempt->quiz->questions->count() }}</p>
            </div>
            <div>
                <p class="text-gray-400">Correct</p>
                <p class="font-bold text-green-600 text-lg">
                    {{ $attempt->answers->where('score_obtained', '>', 0)->count() }}
                </p>
            </div>
            <div>
                <p class="text-gray-400">Wrong / Skipped</p>
                <p class="font-bold text-red-500 text-lg">
                    {{ $attempt->answers->where('score_obtained', 0)->count() }}
                </p>
            </div>
        </div>
    </div>

    {{-- ── Per-Question Breakdown ───────────────────────────────────────── --}}
    <h2 class="font-bold text-gray-900 text-lg mb-4">Answer Review</h2>

    <div class="space-y-5 mb-8">
        @foreach ($attempt->quiz->questions as $question)
            @php
                $answer = $attempt->answers->firstWhere('question_id', $question->id);
                $got    = $answer?->score_obtained ?? 0;
                $correct = $got > 0;
            @endphp

            <div class="bg-white rounded-2xl shadow-sm border
                        {{ $correct ? 'border-green-200' : 'border-red-100' }} p-5">

                {{-- Question header --}}
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div class="flex items-start gap-3">
                        <span class="shrink-0 w-7 h-7 rounded-full flex items-center justify-center
                                     text-xs font-bold
                                     {{ $correct ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                            {{ $loop->iteration }}
                        </span>
                        <div class="text-sm text-gray-800 font-medium leading-relaxed ql-body">
                            {!! $question->body !!}
                        </div>
                    </div>

                    {{-- Score badge --}}
                    <span class="shrink-0 text-xs font-bold px-2.5 py-1 rounded-full
                                 {{ $correct
                                     ? 'bg-green-100 text-green-700'
                                     : 'bg-red-50 text-red-600' }}">
                        {{ $got }} / {{ $question->marks }}
                    </span>
                </div>

                {{-- Per-type answer display --}}
                <div class="pl-10 space-y-3 text-sm">

                    {{-- Choice-type: show each option with tick/cross --}}
                    @if ($question->isChoiceType())
                        @php
                            $selectedIds = $answer ? $answer->getOptionIds() : [];
                        @endphp
                        <div class="space-y-2">
                            @foreach ($question->options as $opt)
                                @php
                                    $isSelected = in_array($opt->id, $selectedIds, true);
                                    $isCorrect  = $opt->is_correct;
                                @endphp
                                <div class="flex items-center gap-3 px-3 py-2 rounded-lg
                                            {{ $isCorrect ? 'bg-green-50 border border-green-200' : '' }}
                                            {{ $isSelected && !$isCorrect ? 'bg-red-50 border border-red-200' : '' }}
                                            {{ !$isSelected && !$isCorrect ? 'border border-gray-100' : '' }}">

                                    {{-- Icon --}}
                                    @if ($isCorrect)
                                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif ($isSelected)
                                        <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <span class="w-4 h-4 shrink-0 rounded-full border-2 border-gray-300"></span>
                                    @endif

                                    {{-- Option content --}}
                                    <div class="flex items-center gap-2">
                                        @if ($opt->image_path)
                                            <img src="{{ asset('storage/' . $opt->image_path) }}"
                                                 alt="" class="h-8 w-8 rounded object-cover">
                                        @endif
                                        <span class="{{ $isCorrect ? 'text-green-800 font-semibold' : 'text-gray-700' }}">
                                            {{ $opt->text }}
                                        </span>
                                    </div>

                                    @if ($isSelected && !$isCorrect)
                                        <span class="ml-auto text-xs text-red-500 font-medium">Your answer</span>
                                    @endif
                                    @if ($isCorrect && $isSelected)
                                        <span class="ml-auto text-xs text-green-600 font-medium">✓ Correct</span>
                                    @endif
                                    @if ($isCorrect && !$isSelected)
                                        <span class="ml-auto text-xs text-green-600 font-medium">Correct answer</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                    {{-- Input types: show submitted vs correct --}}
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="bg-gray-50 rounded-xl p-3 border border-gray-200">
                                <p class="text-xs text-gray-400 font-medium mb-1">Your Answer</p>
                                <p class="font-semibold {{ $correct ? 'text-green-700' : 'text-red-600' }}">
                                    {{ $answer?->getScalarValue() ?? '— not answered —' }}
                                </p>
                            </div>
                            <div class="bg-green-50 rounded-xl p-3 border border-green-200">
                                <p class="text-xs text-green-600 font-medium mb-1">Correct Answer</p>
                                <p class="font-semibold text-green-800">
                                    {{ $question->correct_answer ?? '—' }}
                                </p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        @endforeach
    </div>

    {{-- Actions --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <form method="POST" action="{{ route('quizzes.start', $attempt->quiz) }}" class="flex-1">
            @csrf
            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white
                           font-bold py-3 rounded-xl shadow-sm transition">
                Retry Quiz
            </button>
        </form>
        <a href="{{ route('quizzes.index') }}"
           class="flex-1 text-center border border-gray-300 hover:border-gray-400
                  text-gray-700 font-semibold py-3 rounded-xl transition bg-white">
            All Quizzes
        </a>
    </div>

</div>

@endsection
