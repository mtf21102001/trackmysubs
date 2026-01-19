<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TrackMySubs') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-dark-bg text-white min-h-screen font-sans antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div>
            <a href="/" class="flex flex-col items-center gap-2">
                <div class="p-3 bg-dark-secondary rounded-2xl border border-gray-800 shadow-xl">
                    <h1 class="text-2xl font-bold text-accent-primary tracking-tight">TrackMySubs</h1>
                </div>
            </a>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-8 py-8 bg-dark-secondary border border-gray-800 shadow-2xl overflow-hidden sm:rounded-2xl">
            {{ $slot }}
        </div>

        <div class="mt-8 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} TrackMySubs. Built like Notion.
        </div>
    </div>
</body>

</html>