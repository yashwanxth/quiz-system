<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Quiz System')</title>

    {{-- Tailwind CSS via CDN (no build step required) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js for lightweight interactivity --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* Rich-text question body */
        .ql-body img  { max-width: 100%; border-radius: 0.5rem; margin-top: 0.5rem; }
        .ql-body p    { margin-bottom: 0.5rem; }
        .ql-body ul   { list-style: disc; padding-left: 1.25rem; }
        .ql-body ol   { list-style: decimal; padding-left: 1.25rem; }

        /* Scrollbar */
        ::-webkit-scrollbar        { width: 6px; }
        ::-webkit-scrollbar-track  { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb  { background: #94a3b8; border-radius: 3px; }
    </style>

    @stack('styles')
</head>

<body class="h-full flex flex-col font-sans antialiased text-gray-800">

    {{-- ── Navigation ──────────────────────────────────────────────────── --}}
    <nav class="bg-indigo-700 shadow-md">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <a href="{{ route('quizzes.index') }}"
               class="flex items-center gap-2 text-white font-bold text-xl tracking-tight">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586
                             a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                QuizSystem
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('quizzes.index') }}"
                   class="text-indigo-100 hover:text-white transition text-sm font-medium">
                    All Quizzes
                </a>
                <a href="{{ route('quizzes.create') }}"
                   class="bg-white text-indigo-700 hover:bg-indigo-50 transition
                          px-4 py-2 rounded-lg text-sm font-semibold shadow-sm">
                    + New Quiz
                </a>
            </div>
        </div>
    </nav>

    {{-- ── Flash Messages ───────────────────────────────────────────────── --}}
    @foreach (['success' => 'green', 'info' => 'blue', 'error' => 'red'] as $key => $color)
        @if (session($key))
            <div x-data="{ show: true }" x-show="show" x-cloak
                 x-init="setTimeout(() => show = false, 5000)"
                 class="max-w-6xl mx-auto mt-4 px-4 sm:px-6 lg:px-8 w-full">
                <div class="flex items-center justify-between
                            bg-{{ $color }}-50 border border-{{ $color }}-200
                            text-{{ $color }}-800 rounded-xl px-5 py-3 shadow-sm">
                    <span class="text-sm font-medium">{{ session($key) }}</span>
                    <button @click="show = false" class="text-{{ $color }}-500 hover:text-{{ $color }}-700 ml-4">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293
                                     a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0
                                     01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0
                                     01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                  clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    @endforeach

    {{-- ── Page Content ─────────────────────────────────────────────────── --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    {{-- ── Footer ──────────────────────────────────────────────────────── --}}
    <footer class="border-t border-gray-200 bg-white py-4 text-center text-xs text-gray-400">
        QuizSystem &copy; {{ date('Y') }} — Dynamic Quiz Platform
    </footer>

    @stack('scripts')
</body>
</html>
