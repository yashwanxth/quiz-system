@extends('layouts.app')

@section('title', 'Attempt: ' . $attempt->quiz->title)

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between mb-1">
            <h1 class="text-2xl font-bold text-gray-900">{{ $attempt->quiz->title }}</h1>
            <span class="text-xs bg-indigo-50 text-indigo-600 font-semibold px-3 py-1.5 rounded-full">
                #{{ $attempt->id }}
            </span>
        </div>
        @if ($attempt->quiz->description)
            <p class="text-gray-500 text-sm">{{ $attempt->quiz->description }}</p>
        @endif
        <div class="mt-3 flex items-center gap-4 text-xs text-gray-400">
            <span>{{ $attempt->quiz->questions->count() }} questions</span>
            <span>·</span>
            <span>{{ $attempt->quiz->total_marks }} total marks</span>
            <span>·</span>
            <span>Started {{ $attempt->started_at->diffForHumans() }}</span>
        </div>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 mb-6">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('attempts.submit', $attempt) }}">
        @csrf

        <div class="space-y-6 mb-8">
            @foreach ($attempt->quiz->questions as $question)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6"
                     id="q{{ $question->id }}">

                    {{-- Question Header --}}
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div class="flex items-start gap-3">
                            <span class="shrink-0 w-8 h-8 bg-indigo-100 text-indigo-700
                                         rounded-full flex items-center justify-center
                                         text-sm font-bold">
                                {{ $loop->iteration }}
                            </span>
                            <div>
                                <div class="text-gray-900 text-base font-medium leading-relaxed ql-body">
                                    {!! $question->body !!}
                                </div>

                                {{-- Question image --}}
                                @if ($question->image_path)
                                    <img src="{{ asset('storage/' . $question->image_path) }}"
                                         alt="Question image"
                                         class="mt-3 max-h-52 rounded-xl object-contain
                                                border border-gray-100 shadow-sm">
                                @endif

                                {{-- Video embed --}}
                                @if ($question->video_url)
                                    @php
                                        $embedUrl = $question->video_url;
                                        // Convert standard YouTube URLs to embed
                                        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/', $question->video_url, $m)) {
                                            $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                                        }
                                    @endphp
                                    <div class="mt-3 aspect-video rounded-xl overflow-hidden border border-gray-100 shadow-sm">
                                        <iframe src="{{ $embedUrl }}"
                                                class="w-full h-full"
                                                allow="accelerometer; autoplay; clipboard-write;
                                                       encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <span class="shrink-0 text-xs bg-gray-100 text-gray-500
                                     px-2.5 py-1 rounded-full font-medium whitespace-nowrap">
                            {{ $question->marks }} {{ Str::plural('mark', (int)$question->marks) }}
                        </span>
                    </div>

                    {{-- ── Answer Input by Type ──────────────────────── --}}
                    <div class="pl-11">

                        {{-- BINARY --}}
                        @if ($question->type === 'binary')
                            <div class="flex gap-3">
                                @foreach ($question->options as $option)
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio"
                                               name="answers[{{ $question->id }}]"
                                               value="{{ $option->id }}"
                                               class="peer sr-only">
                                        <div class="border-2 border-gray-200 rounded-xl p-4
                                                    text-center font-semibold text-gray-700
                                                    transition cursor-pointer
                                                    peer-checked:border-indigo-500
                                                    peer-checked:bg-indigo-50
                                                    peer-checked:text-indigo-700
                                                    hover:border-indigo-300">
                                            {{ $option->text }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                        {{-- SINGLE CHOICE --}}
                        @elseif ($question->type === 'single_choice')
                            <div class="space-y-2">
                                @foreach ($question->options as $option)
                                    <label class="flex items-center gap-3 cursor-pointer
                                                  border border-gray-200 hover:border-indigo-300
                                                  rounded-xl p-3.5 transition group">
                                        <input type="radio"
                                               name="answers[{{ $question->id }}]"
                                               value="{{ $option->id }}"
                                               class="w-4 h-4 text-indigo-600 focus:ring-indigo-500
                                                      shrink-0">
                                        <div class="flex items-center gap-3">
                                            @if ($option->image_path)
                                                <img src="{{ asset('storage/' . $option->image_path) }}"
                                                     alt=""
                                                     class="h-12 w-12 rounded-lg object-cover
                                                            border border-gray-100">
                                            @endif
                                            @if ($option->text)
                                                <span class="text-sm text-gray-800">{{ $option->text }}</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                        {{-- MULTIPLE CHOICE --}}
                        @elseif ($question->type === 'multiple_choice')
                            <p class="text-xs text-indigo-600 font-medium mb-3">
                                Select all that apply
                            </p>
                            <div class="space-y-2">
                                @foreach ($question->options as $option)
                                    <label class="flex items-center gap-3 cursor-pointer
                                                  border border-gray-200 hover:border-indigo-300
                                                  rounded-xl p-3.5 transition group">
                                        <input type="checkbox"
                                               name="answers[{{ $question->id }}][]"
                                               value="{{ $option->id }}"
                                               class="w-4 h-4 text-indigo-600 rounded
                                                      focus:ring-indigo-500 shrink-0">
                                        <div class="flex items-center gap-3">
                                            @if ($option->image_path)
                                                <img src="{{ asset('storage/' . $option->image_path) }}"
                                                     alt=""
                                                     class="h-12 w-12 rounded-lg object-cover
                                                            border border-gray-100">
                                            @endif
                                            @if ($option->text)
                                                <span class="text-sm text-gray-800">{{ $option->text }}</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                        {{-- NUMBER INPUT --}}
                        @elseif ($question->type === 'number_input')
                            <input type="number"
                                   name="answers[{{ $question->id }}]"
                                   step="any"
                                   placeholder="Enter your numeric answer…"
                                   class="w-full border border-gray-300 rounded-xl px-4 py-3
                                          text-sm focus:ring-2 focus:ring-indigo-500
                                          focus:border-indigo-500 outline-none transition">

                        {{-- TEXT INPUT --}}
                        @elseif ($question->type === 'text_input')
                            <input type="text"
                                   name="answers[{{ $question->id }}]"
                                   placeholder="Type your answer…"
                                   class="w-full border border-gray-300 rounded-xl px-4 py-3
                                          text-sm focus:ring-2 focus:ring-indigo-500
                                          focus:border-indigo-500 outline-none transition">
                        @endif

                    </div>{{-- /pl-11 --}}
                </div>
            @endforeach
        </div>

        {{-- Submit --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6
                    flex items-center justify-between gap-4">
            <p class="text-sm text-gray-500">
                You can only submit once. Review your answers before submitting.
            </p>
            <button type="submit"
                    onclick="return confirm('Submit the quiz? You cannot change answers after submission.')"
                    class="shrink-0 bg-indigo-600 hover:bg-indigo-700 text-white
                           font-bold px-8 py-3 rounded-xl shadow-sm transition">
                Submit Quiz →
            </button>
        </div>

    </form>
</div>

@endsection
