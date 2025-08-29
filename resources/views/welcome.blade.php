<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 text-gray-900 min-h-screen flex items-center justify-center">

    <main class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl p-10 border border-gray-200 text-center">

            <!-- App Name / Logo -->
            <h1 class="text-4xl font-bold text-indigo-700 mb-3">
                🚀 Welcome to Tasko
            </h1>

            <!-- Tagline -->
            <p class="text-gray-600 mb-8">
                Turn your tasks into achievements, one click at a time
            </p>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row justify-center gap-4">

                {{-- Show login/register if not logged in --}}
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" 
                           class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold shadow hover:bg-indigo-700 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="px-6 py-3 rounded-lg bg-teal-500 text-white font-semibold shadow hover:bg-teal-600 transition">
                            Login
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                               class="px-6 py-3 rounded-lg bg-purple-600 text-white font-semibold shadow hover:bg-purple-700 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif

            </div>
        </div>
    </main>

</body>
</html>
