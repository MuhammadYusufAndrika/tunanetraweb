@extends('layouts.app')

@section('title', 'Materi Pembelajaran - TunaNetra E-Book')

@section('description', 'Koleksi lengkap materi pembelajaran dalam format accessible untuk difabel netra')

@php
    $breadcrumbs = [
        ['title' => 'Beranda', 'url' => route('home')],
        ['title' => 'Materi Pembelajaran']
    ];
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Materi Pembelajaran</h1>
        <p class="text-lg text-gray-600">
            Koleksi materi pembelajaran dalam format .txt dan .docx yang telah dioptimalkan untuk screen reader
        </p>
    </div>
    
    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
        <form action="{{ route('materi.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <label for="search-materi" class="sr-only">Cari materi pembelajaran</label>
                <input 
                    type="search" 
                    id="search-materi"
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Cari berdasarkan judul atau deskripsi materi..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Cari Materi
            </button>
            @if(request('search'))
                <a href="{{ route('materi.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Reset
                </a>
            @endif
        </form>
        
        @if(request('search'))
        <div class="mt-4 text-sm text-gray-600">
            Hasil pencarian untuk: "<strong>{{ request('search') }}</strong>" - {{ $materis->total() }} materi ditemukan
        </div>
        @endif
    </div>
    
    @if($materis->count() > 0)
        <!-- Materials Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($materis as $materi)
            <article class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition duration-300">
                <header class="mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="{{ route('materi.show', $materi) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                            {{ $materi->title }}
                        </a>
                    </h2>
                    <p class="text-gray-600 text-sm line-clamp-3">
                        {{ Str::limit($materi->description, 120) }}
                    </p>
                </header>
                
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4" role="group" aria-label="File information">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                        </svg>
                        Format: {{ strtoupper($materi->file_type) }}
                    </span>
                    <span>Ukuran: {{ $materi->file_size_formatted }}</span>
                </div>
                
                <div class="text-xs text-gray-500 mb-4">
                    <time datetime="{{ $materi->created_at->format('Y-m-d') }}">
                        Ditambahkan: {{ $materi->created_at->format('d M Y') }}
                    </time>
                </div>
                
                <footer class="flex gap-2">
                    <a href="{{ route('materi.show', $materi) }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-center">
                        Baca Detail
                    </a>
                    <a href="{{ route('materi.download', $materi) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download materi {{ $materi->title }}">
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
            {{ $materis->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
            </svg>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                @if(request('search'))
                    Tidak ada materi yang ditemukan
                @else
                    Belum ada materi pembelajaran
                @endif
            </h2>
            <p class="text-gray-600 mb-6">
                @if(request('search'))
                    Coba gunakan kata kunci yang berbeda atau hapus filter pencarian.
                @else
                    Materi pembelajaran akan tampil di sini setelah admin mengunggahnya.
                @endif
            </p>
            @if(request('search'))
                <a href="{{ route('materi.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Lihat Semua Materi
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
