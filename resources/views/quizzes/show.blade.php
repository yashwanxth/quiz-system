@extends('layouts.app')

@section('title', $quiz->title . ' — QuizSystem')

@section('content')

{{-- Breadcrumb --}}
<nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
    <a href="{{ route('quizzes.index') }}" class="hover:text-indigo-600">Quizzes</a>
    <span class="text-gray-300">/</span>
    <span class="text-gray-700 font-medium truncate">{{ $quiz->title }}</span>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- ── Left: Quiz Info ─────────────────────────────────────────── --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $quiz->title }}</h1>

            @if ($quiz->description)
                <p class="text-gray-600 leading-relaxed mb-6">{{ $quiz->description }}</p>
            @endif

            <div class="flex flex-wrap gap-4 text-sm">
                <div class="flex items-center gap-1.5 bg-indigo-50 text-indigo-700
                            px-3 py-1.5 rounded-full font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3
                                 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093
                                 m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $quiz->question_count }} Questions
                </div>
                <div class="flex items-center gap-1.5 bg-green-50 text-green-700
                            px-3 py-1.5 rounded-full font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $quiz->total_marks }} Total Marks
                </div>
            </div>
        </div>

        {{-- Question Preview --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="font-bold text-lg text-gray-800 mb-5">Questions Preview</h2>

            <div class="space-y-4">
                @foreach ($quiz->questions as $q)
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-gray-50
                                border border-gray-100">
                        <span class="shrink-0 w-8 h-8 bg-indigo-100 text-indigo-700
                                     rounded-full flex items-center justify-center
                                     text-sm font-bold">
                            {{ $loop->iteration }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-800 text-sm font-medium leading-relaxed line-clamp-2">
                                {!! strip_tags($q->body) !!}
                            </p>
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-xs bg-white border border-gray-200
                                             text-gray-500 px-2 py-0.5 rounded-full">
                                    {{ $q->getTypeLabel() }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    {{ $q->marks }} {{ Str::plural('mark', (int)$q->marks) }}
                                </span>
                                @if ($q->video_url)
                                    <span class="text-xs text-red-500 font-medium">▶ Video</span>
                                @endif
                                @if ($q->image_path)
                                    <span class="text-xs text-purple-500 font-medium">🖼 Image</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Right: Action Card ───────────────────────────────────────── --}}
    <div class="space-y-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-8">
            <h2 class="font-bold text-gray-900 text-lg mb-2">Ready to attempt?</h2>
            <p class="text-gray-500 text-sm mb-6">
                Answer all {{ $quiz->question_count }} questions and submit to see your score.
            </p>

            <form method="POST" action="{{ route('quizzes.start', $quiz) }}">
                @csrf
                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white
                               font-bold py-3 rounded-xl transition shadow-sm text-base">
                    Start Quiz →
                </button>
            </form>

            <div class="mt-5 border-t border-gray-100 pt-5 space-y-2 text-sm text-gray-500">
                <div class="flex justify-between">
                    <span>Questions</span>
                    <span class="font-semibold text-gray-800">{{ $quiz->question_count }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Total marks</span>
                    <span class="font-semibold text-gray-800">{{ $quiz->total_marks }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Created</span>
                    <span class="font-semibold text-gray-800">{{ $quiz->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Delete --}}
        <form method="POST" action="{{ route('quizzes.destroy', $quiz) }}"
              onsubmit="return confirm('Delete this quiz permanently?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="w-full text-red-600 hover:text-red-800 border border-red-200
                           hover:border-red-400 py-2.5 rounded-xl text-sm font-medium
                           transition bg-white">
                Delete Quiz
            </button>
        </form>
    </div>
</div>

@endsection
