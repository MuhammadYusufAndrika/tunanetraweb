@extends('layouts.app')

@section('title', 'TunaNetra E-Book - Platform Pembelajaran Accessible')

@section('description', 'Platform pembelajaran digital yang accessible untuk difabel netra dengan materi dan audio pembelajaran berkualitas tinggi')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16" role="banner">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">
            Platform E-Book Accessible untuk Difabel Netra
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
            Akses mudah ke materi pembelajaran dalam format teks dan audio yang ramah screen reader
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('materi.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition duration-300">
                Jelajahi Materi
            </a>
            <a href="{{ route('audio.index') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition duration-300">
                Dengarkan Audio
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white" role="region" aria-labelledby="features-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 id="features-heading" class="text-3xl font-bold text-center text-gray-900 mb-12">
            Fitur Unggulan Platform
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <article class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Materi Teks Accessible</h3>
                <p class="text-gray-600">Format .txt dan .docx yang mudah dibaca oleh screen reader dengan struktur yang jelas dan terorganisir</p>
            </article>
            
            <article class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12,3V12.26C11.5,12.09 11,12 10.5,12C8,12 6,14 6,16.5C6,19 8,21 10.5,21C13,21 15,19 15,16.5V6H19V3H12Z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Audio Pembelajaran</h3>
                <p class="text-gray-600">Koleksi audio MP3 berkualitas tinggi dengan kontrol pemutar yang accessible dan opsi download</p>
            </article>
            
            <article class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Pencarian Cerdas</h3>
                <p class="text-gray-600">Sistem pencarian yang powerful untuk menemukan materi berdasarkan judul, deskripsi, atau konten</p>
            </article>
        </div>
    </div>
</section>

<!-- Featured Materials Section -->
@if($featuredMateris->count() > 0)
<section class="py-16 bg-gray-50" role="region" aria-labelledby="featured-materials-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 id="featured-materials-heading" class="text-3xl font-bold text-gray-900">
                Materi Pembelajaran Terbaru
            </h2>
            <a href="{{ route('materi.index') }}" class="text-blue-600 hover:text-blue-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-2 py-1">
                Lihat Semua →
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredMateris as $materi)
            <article class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-300">
                <h3 class="text-lg font-semibold mb-2 text-gray-900">
                    <a href="{{ route('materi.show', $materi) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                        {{ $materi->title }}
                    </a>
                </h3>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    {{ Str::limit($materi->description, 120) }}
                </p>
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                        </svg>
                        {{ strtoupper($materi->file_type) }}
                    </span>
                    <span>{{ $materi->file_size_formatted }}</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('materi.show', $materi) }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-center">
                        Baca Detail
                    </a>
                    <a href="{{ route('materi.download', $materi) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download {{ $materi->title }}">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Audio Section -->
@if($featuredAudios->count() > 0)
<section class="py-16 bg-white" role="region" aria-labelledby="featured-audio-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 id="featured-audio-heading" class="text-3xl font-bold text-gray-900">
                Audio Pembelajaran Terbaru
            </h2>
            <a href="{{ route('audio.index') }}" class="text-blue-600 hover:text-blue-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-2 py-1">
                Lihat Semua →
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredAudios as $audio)
            <article class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-300">
                <h3 class="text-lg font-semibold mb-2 text-gray-900">
                    <a href="{{ route('audio.show', $audio) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                        {{ $audio->title }}
                    </a>
                </h3>
                @if($audio->materi)
                <p class="text-sm text-blue-600 mb-2">Dari: {{ $audio->materi->title }}</p>
                @endif
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    {{ Str::limit($audio->description, 120) }}
                </p>
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12,3V12.26C11.5,12.09 11,12 10.5,12C8,12 6,14 6,16.5C6,19 8,21 10.5,21C13,21 15,19 15,16.5V6H19V3H12Z"/>
                        </svg>
                        @if($audio->duration)
                            {{ $audio->duration_formatted }}
                        @else
                            Audio
                        @endif
                    </span>
                    <span>{{ $audio->file_size_formatted }}</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('audio.show', $audio) }}" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-center">
                        Putar Audio
                    </a>
                    <a href="{{ route('audio.download', $audio) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download {{ $audio->title }}">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Call to Action Section -->
<section class="py-16 bg-blue-600 text-white" role="region" aria-labelledby="cta-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 id="cta-heading" class="text-3xl font-bold mb-4">
            Mulai Belajar Sekarang
        </h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
            Akses ribuan materi pembelajaran yang telah dioptimalkan untuk pengalaman belajar yang accessible dan menyenangkan
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('materi.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition duration-300">
                Eksplorasi Materi
            </a>
            <a href="{{ route('audio.index') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition duration-300">
                Dengarkan Audio
            </a>
        </div>
    </div>
</section>
@endsection
