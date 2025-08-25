@extends('layouts.app')

@section('title', $audio->title . ' - Audio Pembelajaran')

@section('description', Str::limit($audio->description, 160))

@php
    $breadcrumbs = [
        ['title' => 'Beranda', 'url' => route('home')],
        ['title' => 'Audio Pembelajaran', 'url' => route('audio.index')],
        ['title' => $audio->title]
    ];
@endphp

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Audio Header -->
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $audio->title }}</h1>
        
        @if($audio->materi)
        <div class="mb-4">
            <p class="text-blue-600">
                <a href="{{ route('materi.show', $audio->materi) }}" class="hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm font-medium">
                    Bagian dari: {{ $audio->materi->title }}
                </a>
            </p>
        </div>
        @endif
        
        <!-- Audio Meta Information -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div>
                    <dt class="font-medium text-gray-700">Format:</dt>
                    <dd class="text-gray-900 flex items-center mt-1">
                        <svg class="w-4 h-4 mr-1 text-green-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12,3V12.26C11.5,12.09 11,12 10.5,12C8,12 6,14 6,16.5C6,19 8,21 10.5,21C13,21 15,19 15,16.5V6H19V3H12Z"/>
                        </svg>
                        MP3 Audio
                    </dd>
                </div>
                @if($audio->duration)
                <div>
                    <dt class="font-medium text-gray-700">Durasi:</dt>
                    <dd class="text-gray-900 mt-1">{{ $audio->duration_formatted }}</dd>
                </div>
                @endif
                <div>
                    <dt class="font-medium text-gray-700">Ukuran File:</dt>
                    <dd class="text-gray-900 mt-1">{{ $audio->file_size_formatted }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-700">Ditambahkan:</dt>
                    <dd class="text-gray-900 mt-1">
                        <time datetime="{{ $audio->created_at->format('Y-m-d') }}">
                            {{ $audio->created_at->format('d M Y') }}
                        </time>
                    </dd>
                </div>
            </dl>
        </div>
    </header>
    
    <!-- Audio Player Section -->
    <section class="mb-8" aria-labelledby="player-heading">
        <h2 id="player-heading" class="text-xl font-semibold text-gray-900 mb-4">Pemutar Audio</h2>
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <audio 
                id="audio-player"
                controls 
                preload="metadata"
                class="w-full h-12 mb-4"
                aria-label="Audio player for {{ $audio->title }}"
            >
                <source src="{{ route('audio.stream', $audio) }}" type="audio/mpeg">
                <p class="text-gray-600">
                    Browser Anda tidak mendukung pemutar audio HTML5. 
                    <a href="{{ route('audio.download', $audio) }}" class="text-blue-600 hover:text-blue-700 underline">
                        Download file audio
                    </a> untuk diputar dengan aplikasi pilihan Anda.
                </p>
            </audio>
            
            <!-- Audio Controls Help -->
            <div class="text-sm text-gray-600 mt-2">
                <p class="mb-2">Gunakan kontrol keyboard:</p>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-block bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-mono">Space</span>
                    <span>untuk putar/pause,</span>
                    <span class="inline-block bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-mono">←→</span>
                    <span>untuk maju/mundur.</span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Audio Description -->
    <section class="mb-8" aria-labelledby="description-heading">
        <h2 id="description-heading" class="text-xl font-semibold text-gray-900 mb-4">Deskripsi Audio</h2>
        <div class="prose prose-gray max-w-none">
            <p class="text-gray-700 leading-relaxed">{{ $audio->description }}</p>
        </div>
    </section>
    
    <!-- Action Buttons -->
    <section class="mb-8" aria-labelledby="actions-heading">
        <h2 id="actions-heading" class="sr-only">Actions</h2>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('audio.download', $audio) }}" class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-300 text-center flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                </svg>
                Download Audio (MP3)
            </a>
            <a href="{{ route('audio.index') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-300 text-center">
                Kembali ke Daftar Audio
            </a>
        </div>
    </section>
    
    <!-- Accessibility Information -->
    <section class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8" aria-labelledby="accessibility-heading">
        <h2 id="accessibility-heading" class="text-lg font-semibold text-green-900 mb-3 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,16.5L6.5,12L7.91,10.59L11,13.67L16.59,8.09L18,9.5L11,16.5Z"/>
            </svg>
            Petunjuk Accessibility
        </h2>
        <ul class="text-green-800 text-sm space-y-2">
            <li>• Gunakan <kbd class="px-1 py-0.5 bg-green-100 rounded text-xs font-mono">Tab</kbd> untuk navigasi ke kontrol audio</li>
            <li>• Tekan <kbd class="px-1 py-0.5 bg-green-100 rounded text-xs font-mono">Space</kbd> atau <kbd class="px-1 py-0.5 bg-green-100 rounded text-xs font-mono">Enter</kbd> untuk putar/pause</li>
            <li>• Gunakan <kbd class="px-1 py-0.5 bg-green-100 rounded text-xs font-mono">←</kbd> dan <kbd class="px-1 py-0.5 bg-green-100 rounded text-xs font-mono">→</kbd> untuk navigasi timeline</li>
        </ul>
    </section>
    
    <!-- Related Material -->
    @if($audio->materi)
    <section class="mb-8" aria-labelledby="related-material-heading">
        <h2 id="related-material-heading" class="text-xl font-semibold text-gray-900 mb-4">Materi Terkait</h2>
        <article class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-300">
            <h3 class="font-semibold text-gray-900 mb-2">
                <a href="{{ route('materi.show', $audio->materi) }}" class="hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-sm">
                    {{ $audio->materi->title }}
                </a>
            </h3>
            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($audio->materi->description, 200) }}</p>
            <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                    </svg>
                    Format: {{ strtoupper($audio->materi->file_type) }}
                </span>
                <span>Ukuran: {{ $audio->materi->file_size_formatted }}</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('materi.show', $audio->materi) }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-center">
                    Baca Materi
                </a>
                <a href="{{ route('materi.download', $audio->materi) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" aria-label="Download materi {{ $audio->materi->title }}">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                    </svg>
                </a>
            </div>
        </article>
    </section>
    @endif
</div>

@push('scripts')
<script>
// Enhance audio player accessibility
document.addEventListener('DOMContentLoaded', function() {
    const audioPlayer = document.getElementById('audio-player');
    if (audioPlayer) {
        // Make sure the audio player is focusable
        audioPlayer.setAttribute('tabindex', '0');
        
        // Add keyboard event listener to the document
        document.addEventListener('keydown', function(e) {
            // Only handle keyboard shortcuts when the audio player is focused or the key is Space
            if (document.activeElement === audioPlayer || e.key === ' ') {
                switch(e.key) {
                    case ' ':
                        e.preventDefault();
                        if (audioPlayer.paused) {
                            audioPlayer.play();
                        } else {
                            audioPlayer.pause();
                        }
                        break;
                    case 'ArrowLeft':
                        e.preventDefault();
                        audioPlayer.currentTime = Math.max(0, audioPlayer.currentTime - 5);
                        break;
                    case 'ArrowRight':
                        e.preventDefault();
                        audioPlayer.currentTime = Math.min(audioPlayer.duration, audioPlayer.currentTime + 5);
                        break;
                }
            }
        });
        
        // Add ARIA attributes to improve accessibility
        audioPlayer.setAttribute('aria-label', 'Audio player: ' + document.title);
    }
});
</script>
@endpush
@endsection
