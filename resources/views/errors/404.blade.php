<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Signal Lost | TrackMySubs</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased h-screen flex flex-col items-center justify-center overflow-hidden relative selection:bg-[#50c878] selection:text-black">

    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden z-0">
        <!-- Distant Stars (Small dots) -->
        <div class="absolute top-1/4 left-1/4 w-1 h-1 bg-gray-600 rounded-full opacity-50 animate-pulse"></div>
        <div class="absolute top-3/4 left-1/3 w-1.5 h-1.5 bg-gray-700 rounded-full opacity-30"></div>
        <div class="absolute top-1/2 right-1/4 w-1 h-1 bg-gray-500 rounded-full opacity-60 animate-pulse"></div>
        
        <!-- Large Glow -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-[#50c878] rounded-full mix-blend-screen filter blur-[128px] opacity-10"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-600 rounded-full mix-blend-screen filter blur-[128px] opacity-10"></div>
    </div>

    <div class="relative z-10 text-center px-4 max-w-2xl mx-auto">
        <!-- Main Glitch 404 -->
        <h1 class="text-[150px] md:text-[200px] leading-none font-black text-transparent bg-clip-text bg-gradient-to-b from-white to-gray-800 select-none opacity-80"
            style="text-shadow: 0 0 30px rgba(80, 200, 120, 0.1);">
            404
        </h1>

        <div class="space-y-6 -mt-4">
            <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Signal Lost in Space</h2>
            
            <p class="text-gray-400 text-lg md:text-xl max-w-lg mx-auto leading-relaxed">
                The page you are looking for has drifted into the void... or maybe it never existed.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-8">
                <!-- Go Home Button -->
                <a href="{{ route('dashboard') }}" 
                   class="group relative inline-flex items-center justify-center gap-2 px-8 py-3.5 text-sm font-semibold text-black transition-all bg-[#50c878] rounded-lg hover:bg-[#45b069] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#50c878] focus:ring-offset-gray-900">
                    <span>🚀 Return to Dashboard</span>
                </a>

                <!-- Back Button -->
                <button onclick="history.back()" 
                        class="px-8 py-3.5 text-sm font-medium text-gray-400 transition-all border border-gray-800 rounded-lg hover:text-white hover:border-gray-600 hover:bg-white/5 focus:outline-none">
                    Go Back
                </button>
            </div>
        </div>
    </div>

    <!-- Code Decor -->
    <div class="absolute bottom-8 text-center text-xs text-gray-600 font-mono z-10 opacity-50">
        ERROR_CODE: PAGE_NOT_FOUND // SYSTEM_HALTED
    </div>

</body>
</html>
