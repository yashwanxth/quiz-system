@extends('layouts.app')

@section('title', 'All Quizzes — QuizSystem')

@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Quizzes</h1>
        <p class="text-gray-500 mt-1 text-sm">Browse and attempt available quizzes.</p>
    </div>
    <a href="{{ route('quizzes.create') }}"
       class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700
              text-white px-5 py-2.5 rounded-xl font-semibold shadow transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New Quiz
    </a>
</div>

@if ($quizzes->isEmpty())
    <div class="text-center py-24 rounded-2xl border-2 border-dashed border-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto text-gray-300 mb-4"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586
                     a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="text-gray-500 font-medium text-lg">No quizzes yet</p>
        <p class="text-gray-400 text-sm mt-1">Create your first quiz to get started.</p>
        <a href="{{ route('quizzes.create') }}"
           class="mt-5 inline-block bg-indigo-600 text-white px-6 py-2.5
                  rounded-xl font-semibold hover:bg-indigo-700 transition">
            Create Quiz
        </a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($quizzes as $quiz)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100
                        hover:shadow-md transition flex flex-col">
                <div class="p-6 flex-1">
                    {{-- Header --}}
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <h2 class="text-lg font-bold text-gray-900 leading-snug line-clamp-2">
                            {{ $quiz->title }}
                        </h2>
                        <span class="shrink-0 bg-indigo-50 text-indigo-700 text-xs
                                     font-semibold px-2.5 py-1 rounded-full whitespace-nowrap">
                            {{ $quiz->questions_count }}
                            {{ Str::plural('Q', $quiz->questions_count) }}
                        </span>
                    </div>

                    @if ($quiz->description)
                        <p class="text-gray-500 text-sm line-clamp-3 leading-relaxed">
                            {{ $quiz->description }}
                        </p>
                    @endif
                </div>

                <div class="px-6 pb-5 pt-2 border-t border-gray-50 flex items-center
                            justify-between gap-3 mt-auto">
                    <span class="text-xs text-gray-400">
                        {{ $quiz->created_at->diffForHumans() }}
                    </span>
                    <div class="flex gap-2">
                        <a href="{{ route('quizzes.show', $quiz) }}"
                           class="text-indigo-600 hover:text-indigo-800 text-sm font-medium
                                  border border-indigo-200 hover:border-indigo-400
                                  px-3 py-1.5 rounded-lg transition">
                            View
                        </a>

                        <form method="POST" action="{{ route('quizzes.start', $quiz) }}">
                            @csrf
                            <button type="submit"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white
                                           text-sm font-semibold px-4 py-1.5 rounded-lg
                                           transition shadow-sm">
                                Attempt
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $quizzes->links() }}
    </div>
@endif

@endsection
