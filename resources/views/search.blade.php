@extends('layouts.app')

@section('title', 'Hasil Pencarian: ' . $query . ' - TunaNetra E-Book')

@section('description', 'Hasil pencarian untuk "' . $query . '" pada platform pembelajaran accessible TunaNetra E-Book')

@php
    $breadcrumbs = [
        ['title' => 'Beranda', 'url' => route('home')],
        ['title' => 'Hasil Pencarian: ' . $query]
    ];
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Search Header -->
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">
            Hasil Pencarian
        </h1>
        <p class="text-lg text-gray-600 mb-4">
            Menampilkan hasil untuk: "<span class="font-semibold text-gray-900">{{ $query }}</span>"
        </p>
        
        <!-- Search Form -->
        <form action="{{ route('search') }}" method="GET" class="max-w-2xl">
            <div class="flex gap-2">
                <label for="search-query" class="sr-only">Cari ulang dengan kata kunci berbeda</label>
                <input 
                    type="search" 
                    id="search-query"
                    name="q" 
                    value="{{ $query }}"
                    placeholder="Cari materi atau audio pembelajaran..." 
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Cari
                </button>
            </div>
        </form>
    </header>
    
    <!-- Results Summary -->
    <div class="bg-gray-50 rounded-lg p-4 mb-8">
        <p class="text-sm text-gray-700">
            Ditemukan 
            <span class="font-semibold">{{ $materis->count() + $audios->count() }}</span> 
            hasil 
            (<span class="font-medium">{{ $materis->count() }} materi</span> dan 
            <span class="font-medium">{{ $audios->count() }} audio</span>)
        </p>
    </div>
    
    @if($materis->count() > 0 || $audios->count() > 0)
        <!-- Materials Section -->
        @if($materis->count() > 0)
        <section class="mb-12" aria-labelledby="materials-heading">
            <header class="flex items-center justify-between mb-6">
                <h2 id="materials-heading" class="text-2xl font-bold text-gray-900">
                    Materi Pembelajaran ({{ $materis->count() }})
                </h2>
                @if($materis->count() >= 10)
                <a href="{{ route('materi.index', ['search' => $query]) }}" class="text-blue-600 hover:text-blue-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-2 py-1">
                    Lihat Semua →
                </a>
                @endif
            </header>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($materis as $materi)
                <article class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition duration-300">
                    <header class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <a href="{{ route('materi.show', $materi) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                                {{ $materi->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm line-clamp-3">
                            {{ Str::limit($materi->description, 120) }}
                        </p>
                    </header>
                    
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                            </svg>
                            {{ strtoupper($materi->file_type) }}
                        </span>
                        <span>{{ $materi->file_size_formatted }}</span>
                    </div>
                    
                    <footer class="flex gap-2">
                        <a href="{{ route('materi.show', $materi) }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-center">
                            Baca Detail
                        </a>
                        <a href="{{ route('materi.download', $materi) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download {{ $materi->title }}">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                            </svg>
                        </a>
                    </footer>
                </article>
                @endforeach
            </div>
        </section>
        @endif
        
        <!-- Audio Section -->
        @if($audios->count() > 0)
        <section class="mb-12" aria-labelledby="audios-heading">
            <header class="flex items-center justify-between mb-6">
                <h2 id="audios-heading" class="text-2xl font-bold text-gray-900">
                    Audio Pembelajaran ({{ $audios->count() }})
                </h2>
                @if($audios->count() >= 10)
                <a href="{{ route('audio.index', ['search' => $query]) }}" class="text-blue-600 hover:text-blue-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-2 py-1">
                    Lihat Semua →
                </a>
                @endif
            </header>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($audios as $audio)
                <article class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition duration-300">
                    <header class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <a href="{{ route('audio.show', $audio) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                                {{ $audio->title }}
                            </a>
                        </h3>
                        @if($audio->materi)
                        <p class="text-sm text-blue-600 mb-2">
                            <a href="{{ route('materi.show', $audio->materi) }}" class="hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                                Dari: {{ $audio->materi->title }}
                            </a>
                        </p>
                        @endif
                        <p class="text-gray-600 text-sm line-clamp-3">
                            {{ Str::limit($audio->description, 120) }}
                        </p>
                    </header>
                    
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12,3V12.26C11.5,12.09 11,12 10.5,12C8,12 6,14 6,16.5C6,19 8,21 10.5,21C13,21 15,19 15,16.5V6H19V3H12Z"/>
                            </svg>
                            @if($audio->duration)
                                {{ $audio->duration_formatted }}
                            @else
                                MP3
                            @endif
                        </span>
                        <span>{{ $audio->file_size_formatted }}</span>
                    </div>
                    
                    <footer class="flex gap-2">
                        <a href="{{ route('audio.show', $audio) }}" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-center">
                            Putar Audio
                        </a>
                        <a href="{{ route('audio.download', $audio) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download {{ $audio->title }}">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                            </svg>
                        </a>
                    </footer>
                </article>
                @endforeach
            </div>
        </section>
        @endif
        
        <!-- Search Tips -->
        <section class="bg-blue-50 border border-blue-200 rounded-lg p-6" aria-labelledby="search-tips-heading">
            <h2 id="search-tips-heading" class="text-lg font-semibold text-blue-900 mb-3">Tips Pencarian</h2>
            <ul class="text-blue-800 text-sm space-y-1">
                <li>• Gunakan kata kunci yang spesifik untuk hasil yang lebih akurat</li>
                <li>• Coba variasi kata atau sinonim jika tidak menemukan yang dicari</li>
                <li>• Pencarian mencakup judul, deskripsi, dan konten terkait</li>
                <li>• Gunakan navigasi keyboard (Tab, Enter) untuk akses yang mudah</li>
            </ul>
        </section>
        
    @else
        <!-- No Results -->
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z"/>
            </svg>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                Tidak ada hasil yang ditemukan
            </h2>
            <p class="text-gray-600 mb-6">
                Maaf, tidak ada materi atau audio yang cocok dengan pencarian "<strong>{{ $query }}</strong>".
            </p>
            <div class="space-y-4">
                <p class="text-sm text-gray-600">Saran:</p>
                <ul class="text-sm text-gray-600 space-y-1 max-w-md mx-auto">
                    <li>• Periksa ejaan kata kunci</li>
                    <li>• Gunakan kata yang lebih umum</li>
                    <li>• Coba kata kunci yang berbeda</li>
                    <li>• Jelajahi kategori materi atau audio</li>
                </ul>
                <div class="flex flex-col sm:flex-row gap-4 justify-center mt-6">
                    <a href="{{ route('materi.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Jelajahi Materi
                    </a>
                    <a href="{{ route('audio.index') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        Jelajahi Audio
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
