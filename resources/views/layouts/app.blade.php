<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TrackMySubs')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-dark-bg text-gray-100 font-sans antialiased overflow-x-hidden selection:bg-accent-primary selection:text-black">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-dark-secondary border-r border-gray-800 flex-shrink-0 flex flex-col fixed md:relative z-30 h-full transition-transform duration-300 transform"
               :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
               x-data="{ sidebarOpen: window.innerWidth >= 768 }"
               x-init="$watch('sidebarOpen', value => document.body.classList.toggle('overflow-hidden', window.innerWidth < 768 && value))"
               @resize.window="sidebarOpen = window.innerWidth >= 768">
            
            <!-- Logo -->
            <div class="h-16 flex items-center px-6 border-b border-gray-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-xl tracking-tight">
                    <span class="text-accent-primary">✦</span> TrackMySubs
                </a>
            </div>

            <!-- User Info -->
            <div class="px-4 py-4 border-b border-gray-800">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-dark-tertiary transition cursor-pointer group">
                    <div class="w-8 h-8 rounded bg-gradient-to-br from-accent-primary to-blue-600 flex items-center justify-center text-xs font-bold text-white uppercase group-hover:shadow-[0_0_10px_rgba(79,70,229,0.5)] transition">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate text-gray-200 group-hover:text-white transition">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate group-hover:text-gray-400 transition">{{ auth()->user()->email }}</p>
                    </div>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <p class="px-3 text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Main</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('dashboard') ? 'bg-dark-tertiary text-white' : 'text-gray-400 hover:bg-dark-tertiary hover:text-gray-200' }}">
                    <span>📊</span> Dashboard
                </a>
                
                <a href="{{ route('subscriptions.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('subscriptions.index') || request()->routeIs('subscriptions.create') ? 'bg-dark-tertiary text-white' : 'text-gray-400 hover:bg-dark-tertiary hover:text-gray-200' }}">
                    <span>💳</span> Subscriptions
                </a>
                
                <a href="{{ route('subscriptions.archive') }}" class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('subscriptions.archive') ? 'bg-dark-tertiary text-white' : 'text-gray-400 hover:bg-dark-tertiary hover:text-gray-200' }}">
                    <span>📦</span> Archive
                </a>

                <p class="px-3 text-xs font-bold text-gray-500 uppercase tracking-wider mt-6 mb-2">System</p>
                
                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('settings.index') ? 'bg-dark-tertiary text-white' : 'text-gray-400 hover:bg-dark-tertiary hover:text-gray-200' }}">
                    <span>⚙️</span> Settings
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.users.*') ? 'bg-dark-tertiary text-white' : 'text-gray-400 hover:bg-dark-tertiary hover:text-gray-200' }}">
                        <span>👥</span> Add User
                    </a>
                    <a href="{{ route('admin.logs') }}" class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.logs') ? 'bg-dark-tertiary text-white' : 'text-gray-400 hover:bg-dark-tertiary hover:text-gray-200' }}">
                        <span>📜</span> Logs
                    </a>
                @endif
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-3 py-2 w-full rounded-md text-gray-400 hover:text-red-400 hover:bg-red-500/10 transition">
                        <span>🚪</span> Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content (Wrapper) -->
        <main class="flex-1 overflow-y-auto bg-dark-bg relative w-full" id="main-content">
            <!-- Mobile Header -->
            <div class="md:hidden h-16 border-b border-gray-800 flex items-center justify-between px-4 sticky top-0 bg-dark-bg/80 backdrop-blur z-20">
                 <div class="flex items-center gap-2 font-bold text-lg">
                    <span class="text-accent-primary">✦</span> TrackMySubs
                </div>
                <button @click="$dispatch('toggle-sidebar')" class="p-2 text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>

            <div class="p-4 md:p-8 pb-32">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-900/20 border border-green-800/50 text-green-400 rounded-lg flex items-center gap-3" x-data="{ show: true }" x-show="show">
                        <span>✅</span>
                        {{ session('success') }}
                        <button @click="show = false" class="ml-auto hover:text-green-300">×</button>
                    </div>
                @endif

                @yield('content')
                <!-- Fallback for Breeze views using slot -->
                @if(isset($slot))
                    {{ $slot }}
                @endif
            </div>
        </main>
        
        <!-- Mobile Sidebar Overlay & Logic -->
        <div x-data="{ open: false }" 
             @toggle-sidebar.window="open = !open"
             class="md:hidden">
            
            <!-- Backdrop -->
            <div x-show="open" 
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-black/50 z-40 backdrop-blur-sm"
                 @click="open = false"></div>

            <!-- Slide-over Sidebar -->
            <div x-show="open"
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="fixed inset-y-0 left-0 w-64 bg-dark-secondary border-r border-gray-800 z-50 flex flex-col h-full shadow-2xl">
                 
                 <!-- Mobile Sidebar Content (Clone of desktop) -->
                 <div class="h-16 flex items-center justify-between px-6 border-b border-gray-800">
                    <span class="font-bold text-xl tracking-tight text-white">Menu</span>
                    <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
                 </div>
                 
                 <!-- Navigation Links (Repeated for mobile simplicity or could use component) -->
                 <div class="flex-1 overflow-y-auto py-4">
                     <!-- ... same links ... -->
                     <nav class="px-3 space-y-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-400 hover:bg-dark-tertiary hover:text-gray-200"><span>📊</span> Dashboard</a>
                        <a href="{{ route('subscriptions.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-400 hover:bg-dark-tertiary hover:text-gray-200"><span>💳</span> Subscriptions</a>
                        <a href="{{ route('subscriptions.archive') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-400 hover:bg-dark-tertiary hover:text-gray-200"><span>📦</span> Archive</a>
                        <div class="border-t border-gray-800 my-2"></div>
                        <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-400 hover:bg-dark-tertiary hover:text-gray-200"><span>⚙️</span> Settings</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.users.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-400 hover:bg-dark-tertiary hover:text-gray-200"><span>👥</span> Add User</a>
                        @endif
                        <div class="border-t border-gray-800 my-2"></div>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-400 hover:bg-dark-tertiary hover:text-gray-200">
                            <span>👤</span> Profile
                        </a>
                     </nav>
                 </div>
                 
                 <div class="p-4 border-t border-gray-800">
                     <form method="POST" action="{{ route('logout') }}">
                         @csrf
                         <button class="flex items-center gap-3 px-3 py-2 w-full rounded-md text-red-400 hover:bg-red-500/10"><span>🚪</span> Log Out</button>
                     </form>
                 </div>
            </div>
        </div>

    </div>
</body>
</html>
