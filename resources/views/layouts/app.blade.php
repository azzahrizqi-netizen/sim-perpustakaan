<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-100" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Mobile sidebar backdrop -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition-opacity ease-linear duration-300" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="fixed inset-0 z-20 bg-gray-900 bg-opacity-50 lg:hidden" 
             @click="sidebarOpen = false"></div>
        
        <!-- Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'" class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-white border-r border-gray-200 lg:translate-x-0 lg:static lg:inset-auto flex flex-col justify-between print:hidden">
            <div>
                <div class="flex items-center justify-center h-16 border-b border-gray-200 px-4">
                    <span class="text-xl font-bold text-indigo-600 truncate">{{ config('app.name', 'SIM Perpustakaan') }}</span>
                </div>
                
                <nav class="p-4 flex flex-col space-y-1">
                    @php
                        $navItemClass = "flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors group";
                        $activeClass = "bg-indigo-50 text-indigo-700";
                        $inactiveClass = "text-gray-700 hover:bg-gray-100 hover:text-gray-900";
                    @endphp

                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? $activeClass : $inactiveClass }} {{ $navItemClass }}">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        Dashboard
                    </a>

                    <!-- Kategori -->
                    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? $activeClass : $inactiveClass }} {{ $navItemClass }}">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('categories.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                        Kategori
                    </a>

                    <!-- Buku -->
                    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? $activeClass : $inactiveClass }} {{ $navItemClass }}">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('books.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        Buku
                    </a>

                    <!-- Anggota -->
                    <a href="{{ route('members.index') }}" class="{{ request()->routeIs('members.*') ? $activeClass : $inactiveClass }} {{ $navItemClass }}">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('members.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        Anggota
                    </a>

                    <!-- Peminjaman -->
                    <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? $activeClass : $inactiveClass }} {{ $navItemClass }}">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('loans.*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        Peminjaman
                    </a>

                    @if(auth()->user()->role === 'admin')
                    <!-- Laporan (Admin Only) -->
                    <a href="{{ url('/reports/loans') }}" class="{{ request()->is('reports*') ? $activeClass : $inactiveClass }} {{ $navItemClass }}">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->is('reports*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Laporan
                    </a>
                    @endif
                </nav>
            </div>
            
            <!-- User Profile Bottom -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                    <div class="ml-3 truncate">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 transition-colors rounded-lg border border-red-100">
                        Keluar Sistem
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Topbar (Mobile Hamburger & Breadcrumb) -->
            <header class="bg-white shadow-sm z-10 flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8 print:hidden">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-700 focus:outline-none lg:hidden mr-4 p-1 rounded-md">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    
                    <!-- Breadcrumbs -->
                    <div class="flex text-sm text-gray-500 font-medium space-x-2">
                        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Beranda</a>
                        @if(request()->segment(1) && request()->segment(1) !== 'dashboard')
                            <span>/</span>
                            <span class="capitalize text-gray-900 font-semibold">{{ request()->segment(1) }}</span>
                            @if(request()->segment(2) && !is_numeric(request()->segment(2)))
                                <span>/</span>
                                <span class="capitalize text-gray-900 font-semibold">{{ request()->segment(2) }}</span>
                            @endif
                        @endif
                    </div>
                </div>
                
                <!-- Header Slot (Optional display on large screens) -->
                @isset($header)
                    <div class="font-semibold text-lg text-gray-800 leading-tight hidden sm:block">
                        {{ $header }}
                    </div>
                @endisset
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 relative">
                {{ $slot }}
            </main>
            
        </div>
    </div>
</body>
</html>
