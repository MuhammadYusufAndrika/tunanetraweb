<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'TunaNetra E-Book - Platform Pembelajaran Accessible')</title>
    
    <!-- Meta tags for accessibility -->
    <meta name="description" content="@yield('description', 'Platform pembelajaran digital yang accessible untuk difabel netra dengan materi dan audio pembelajaran berkualitas')">
    <meta name="keywords" content="e-book, difabel netra, accessible, pembelajaran, audio, screen reader">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional head content -->
    @stack('head')
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <!-- Skip to main content link for screen readers -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium z-50">
        Skip to main content
    </a>
    
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200" role="banner">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" role="navigation" aria-label="Main navigation">
            <div class="flex justify-between h-16">
                <!-- Logo and brand -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 text-xl font-bold text-blue-600 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-2 py-1" aria-label="TunaNetra E-Book Home">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <span>TunaNetra E-Book</span>
                    </a>
                </div>
                
                <!-- Search bar -->
                <div class="flex-1 max-w-lg mx-8">
                    <form action="{{ route('search') }}" method="GET" class="relative" role="search">
                        <label for="search" class="sr-only">Search materials and audio content</label>
                        <input 
                            type="search" 
                            id="search"
                            name="q" 
                            value="{{ request('q') }}"
                            placeholder="Cari materi atau audio pembelajaran..." 
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                            aria-describedby="search-help"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <button type="submit" class="sr-only">Search</button>
                        <div id="search-help" class="sr-only">Enter keywords to search for learning materials and audio content</div>
                    </form>
                </div>
                
                <!-- Navigation links -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ request()->routeIs('home') ? 'text-blue-600 bg-blue-50' : '' }}" aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">
                        Beranda
                    </a>
                    <a href="{{ route('materi.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ request()->routeIs('materi.*') ? 'text-blue-600 bg-blue-50' : '' }}" aria-current="{{ request()->routeIs('materi.*') ? 'page' : 'false' }}">
                        Materi Pembelajaran
                    </a>
                    <a href="{{ route('audio.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ request()->routeIs('audio.*') ? 'text-blue-600 bg-blue-50' : '' }}" aria-current="{{ request()->routeIs('audio.*') ? 'page' : 'false' }}">
                        Audio Pembelajaran
                    </a>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Main content -->
    <main id="main-content" class="min-h-screen" role="main">
        <!-- Breadcrumbs -->
        @if(isset($breadcrumbs) && count($breadcrumbs) > 0)
        <nav aria-label="Breadcrumb" class="bg-gray-100 border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                <ol class="flex items-center space-x-2 text-sm">
                    @foreach($breadcrumbs as $index => $breadcrumb)
                        <li class="flex items-center">
                            @if($index > 0)
                                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            @endif
                            @if(isset($breadcrumb['url']) && $index < count($breadcrumbs) - 1)
                                <a href="{{ $breadcrumb['url'] }}" class="text-blue-600 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                                    {{ $breadcrumb['title'] }}
                                </a>
                            @else
                                <span class="text-gray-700" aria-current="page">{{ $breadcrumb['title'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </nav>
        @endif
        
        <!-- Page content -->
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12" role="contentinfo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">TunaNetra E-Book</h3>
                    <p class="text-gray-300 text-sm">
                        Platform pembelajaran digital yang accessible untuk difabel netra dengan materi dan audio pembelajaran berkualitas.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Navigation</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-800 rounded-sm">Beranda</a></li>
                        <li><a href="{{ route('materi.index') }}" class="text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-800 rounded-sm">Materi Pembelajaran</a></li>
                        <li><a href="{{ route('audio.index') }}" class="text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-800 rounded-sm">Audio Pembelajaran</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Accessibility</h3>
                    <p class="text-gray-300 text-sm mb-2">
                        Platform ini didesain dengan standar accessibility untuk screen reader dan teknologi assistive lainnya.
                    </p>
                    <p class="text-gray-300 text-sm">
                        Gunakan Tab untuk navigasi dan Enter untuk memilih.
                    </p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-300">
                <p>&copy; {{ date('Y') }} TunaNetra E-Book. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Additional scripts -->
    @stack('scripts')
</body>
</html>
