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

  <style>
    .premium-bg {
      background-color: #050505;
      background-image:
        radial-gradient(circle at 0% 0%, rgba(79, 70, 229, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 100% 100%, rgba(16, 185, 129, 0.1) 0%, transparent 50%);
    }

    .glass-card {
      background: rgba(20, 20, 20, 0.7);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .input-group:focus-within {
      border-color: #4f46e5;
      box-shadow: 0 0 0 1px #4f46e5;
    }
  </style>
</head>

<body
  class="premium-bg text-white min-h-screen font-sans antialiased flex flex-col items-center justify-center relative overflow-hidden sm:px-6 lg:px-8">

  <!-- Subtle animated orb (optional, simplified) -->
  <div
    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-indigo-500/5 rounded-full blur-3xl pointer-events-none">
  </div>

  <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10">
    <!-- Logo -->
    <div class="flex justify-center mb-8">
      <a href="/" class="flex items-center gap-2 group">
        <div
          class="bg-gradient-to-tr from-indigo-500 to-purple-600 p-2.5 rounded-xl shadow-lg group-hover:shadow-indigo-500/20 transition-all duration-300">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
              d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
            </path>
          </svg>
        </div>
        <span
          class="text-2xl font-bold tracking-tight text-white group-hover:text-gray-200 transition">TrackMySubs</span>
      </a>
    </div>

    <!-- Card -->
    <div class="glass-card py-10 px-8 sm:rounded-2xl sm:px-10">
      {{ $slot }}
    </div>

    <!-- Footer Text -->
    <p class="mt-8 text-center text-xs text-gray-500">
      &copy; {{ date('Y') }} TrackMySubs Inc. All rights reserved.
    </p>
  </div>

</body>

</html>