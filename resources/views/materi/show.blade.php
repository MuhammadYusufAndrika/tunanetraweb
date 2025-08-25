@extends('layouts.app')

@section('title', $materi->title . ' - Materi Pembelajaran')

@section('description', Str::limit($materi->description, 160))

@php
    $breadcrumbs = [
        ['title' => 'Beranda', 'url' => route('home')],
        ['title' => 'Materi Pembelajaran', 'url' => route('materi.index')],
        ['title' => $materi->title]
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Material Header -->
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $materi->title }}</h1>
        
        <!-- Material Meta Information -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div>
                    <dt class="font-medium text-gray-700">Format File:</dt>
                    <dd class="text-gray-900 flex items-center mt-1">
                        <svg class="w-4 h-4 mr-1 text-blue-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                        </svg>
                        {{ strtoupper($materi->file_type) }}
                    </dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-700">Ukuran File:</dt>
                    <dd class="text-gray-900 mt-1">{{ $materi->file_size_formatted }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-700">Ditambahkan:</dt>
                    <dd class="text-gray-900 mt-1">
                        <time datetime="{{ $materi->created_at->format('Y-m-d') }}">
                            {{ $materi->created_at->format('d M Y') }}
                        </time>
                    </dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-700">Status:</dt>
                    <dd class="text-gray-900 mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Tersedia
                        </span>
                    </dd>
                </div>
            </dl>
        </div>
    </header>
    
    <!-- Material Description -->
    <section class="mb-8" aria-labelledby="description-heading">
        <h2 id="description-heading" class="text-xl font-semibold text-gray-900 mb-4">Deskripsi Materi</h2>
        <div class="prose prose-gray max-w-none">
            <p class="text-gray-700 leading-relaxed">{{ $materi->description }}</p>
        </div>
    </section>
    
    <!-- Action Buttons -->
    <section class="mb-8" aria-labelledby="actions-heading">
        <h2 id="actions-heading" class="sr-only">Actions</h2>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('materi.download', $materi) }}" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-300 text-center flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                </svg>
                Download Materi ({{ strtoupper($materi->file_type) }})
            </a>
            <a href="{{ route('materi.index') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-300 text-center">
                Kembali ke Daftar Materi
            </a>
        </div>
    </section>
    
    <!-- Accessibility Information -->
    <section class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8" aria-labelledby="accessibility-heading">
        <h2 id="accessibility-heading" class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,16.5L6.5,12L7.91,10.59L11,13.67L16.59,8.09L18,9.5L11,16.5Z"/>
            </svg>
            Informasi Accessibility
        </h2>
        <ul class="text-blue-800 text-sm space-y-1">
            <li>• File dalam format {{ strtoupper($materi->file_type) }} dapat dibaca dengan mudah oleh screen reader</li>
            <li>• Struktur dokumen telah dioptimalkan untuk navigasi keyboard</li>
            <li>• Konten telah diformat dengan heading yang jelas dan konsisten</li>
            <li>• File dapat diunduh dan dibuka dengan aplikasi pilihan Anda</li>
        </ul>
    </section>
    
    <!-- Related Audio Content -->
    @if($relatedAudios->count() > 0)
    <section class="mb-8" aria-labelledby="related-audio-heading">
        <h2 id="related-audio-heading" class="text-xl font-semibold text-gray-900 mb-4">Audio Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($relatedAudios as $audio)
            <article class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300">
                <h3 class="font-medium text-gray-900 mb-2">
                    <a href="{{ route('audio.show', $audio) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                        {{ $audio->title }}
                    </a>
                </h3>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($audio->description, 100) }}</p>
                <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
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
                    <a href="{{ route('audio.show', $audio) }}" class="flex-1 bg-green-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-center">
                        Putar
                    </a>
                    <a href="{{ route('audio.download', $audio) }}" class="bg-gray-100 text-gray-700 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download audio {{ $audio->title }}">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
