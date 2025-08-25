@extends('layouts.app')

@section('title', 'Audio Pembelajaran - TunaNetra E-Book')

@section('description', 'Koleksi lengkap audio pembelajaran dalam format MP3 yang accessible untuk difabel netra')

@php
    $breadcrumbs = [
        ['title' => 'Beranda', 'url' => route('home')],
        ['title' => 'Audio Pembelajaran']
    ];
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Audio Pembelajaran</h1>
        <p class="text-lg text-gray-600">
            Koleksi audio pembelajaran dalam format MP3 berkualitas tinggi yang dapat diputar langsung atau diunduh
        </p>
    </div>
    
    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
        <form action="{{ route('audio.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <label for="search-audio" class="sr-only">Cari audio pembelajaran</label>
                <input 
                    type="search" 
                    id="search-audio"
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Cari berdasarkan judul, deskripsi, atau materi terkait..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Cari Audio
            </button>
            @if(request('search'))
                <a href="{{ route('audio.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Reset
                </a>
            @endif
        </form>
        
        @if(request('search'))
        <div class="mt-4 text-sm text-gray-600">
            Hasil pencarian untuk: "<strong>{{ request('search') }}</strong>" - {{ $audios->total() }} audio ditemukan
        </div>
        @endif
    </div>
    
    @if($audios->count() > 0)
        <!-- Audio Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($audios as $audio)
            <article class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition duration-300">
                <header class="mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="{{ route('audio.show', $audio) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                            {{ $audio->title }}
                        </a>
                    </h2>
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
                
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4" role="group" aria-label="Audio information">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12,3V12.26C11.5,12.09 11,12 10.5,12C8,12 6,14 6,16.5C6,19 8,21 10.5,21C13,21 15,19 15,16.5V6H19V3H12Z"/>
                        </svg>
                        @if($audio->duration)
                            Durasi: {{ $audio->duration_formatted }}
                        @else
                            Format: MP3
                        @endif
                    </span>
                    <span>Ukuran: {{ $audio->file_size_formatted }}</span>
                </div>
                
                <div class="text-xs text-gray-500 mb-4">
                    <time datetime="{{ $audio->created_at->format('Y-m-d') }}">
                        Ditambahkan: {{ $audio->created_at->format('d M Y') }}
                    </time>
                </div>
                
                <footer class="flex gap-2">
                    <a href="{{ route('audio.show', $audio) }}" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-center">
                        Putar Audio
                    </a>
                    <a href="{{ route('audio.download', $audio) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download audio {{ $audio->title }}">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                        </svg>
                        <span class="sr-only">Download</span>
                    </a>
                </footer>
            </article>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-8">
            {{ $audios->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12,3V12.26C11.5,12.09 11,12 10.5,12C8,12 6,14 6,16.5C6,19 8,21 10.5,21C13,21 15,19 15,16.5V6H19V3H12Z"/>
            </svg>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                @if(request('search'))
                    Tidak ada audio yang ditemukan
                @else
                    Belum ada audio pembelajaran
                @endif
            </h2>
            <p class="text-gray-600 mb-6">
                @if(request('search'))
                    Coba gunakan kata kunci yang berbeda atau hapus filter pencarian.
                @else
                    Audio pembelajaran akan tampil di sini setelah admin mengunggahnya.
                @endif
            </p>
            @if(request('search'))
                <a href="{{ route('audio.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Lihat Semua Audio
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
