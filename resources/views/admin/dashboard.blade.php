x   @extends('admin.layout')

@section('title', 'Dashboard - Admin Panel')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">
            Selamat Datang, {{ auth('admin')->user()->name }}!
        </h3>
        <p class="text-gray-600">
            Kelola konten pembelajaran untuk platform TunaNetra E-Book yang accessible.
        </p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Materials -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-gray-900">{{ $stats['materis'] }}</h4>
                    <p class="text-sm text-gray-600">Total Materi</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.materi.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Kelola Materi →
                </a>
            </div>
        </div>
        
        <!-- Total Audio -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12,3V12.26C11.5,12.09 11,12 10.5,12C8,12 6,14 6,16.5C6,19 8,21 10.5,21C13,21 15,19 15,16.5V6H19V3H12Z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-gray-900">{{ $stats['audios'] }}</h4>
                    <p class="text-sm text-gray-600">Total Audio</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.audio.index') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                    Kelola Audio →
                </a>
            </div>
        </div>
        
        <!-- Total Admins -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-gray-900">{{ $stats['admins'] }}</h4>
                    <p class="text-sm text-gray-600">Total Admin</p>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500">User Management</span>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.materi.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-md transition duration-150">
                <svg class="w-8 h-8 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                </svg>
                <div>
                    <h4 class="font-medium text-gray-900">Upload Materi</h4>
                    <p class="text-sm text-gray-600">Tambah materi baru</p>
                </div>
            </a>
            
            <a href="{{ route('admin.audio.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:shadow-md transition duration-150">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                </svg>
                <div>
                    <h4 class="font-medium text-gray-900">Upload Audio</h4>
                    <p class="text-sm text-gray-600">Tambah audio baru</p>
                </div>
            </a>
            
            <a href="{{ route('home') }}" target="_blank" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-purple-300 hover:shadow-md transition duration-150">
                <svg class="w-8 h-8 text-purple-600 mr-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14,3V5H17.59L7.76,14.83L9.17,16.24L19,6.41V10H21V3M19,19H5V5H12V3H5C3.89,3 3,3.9 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V12H19V19Z"/>
                </svg>
                <div>
                    <h4 class="font-medium text-gray-900">Lihat Website</h4>
                    <p class="text-sm text-gray-600">Buka tab baru</p>
                </div>
            </a>
            
            <a href="{{ route('admin.materi.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-gray-300 hover:shadow-md transition duration-150">
                <svg class="w-8 h-8 text-gray-600 mr-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9,5V9H21V5M9,19H21V15H9M9,14H21V10H9M4,9H8L6,7L4,9M4,19H8L6,17L4,19M4,14H8L6,12L4,14Z"/>
                </svg>
                <div>
                    <h4 class="font-medium text-gray-900">Kelola Konten</h4>
                    <p class="text-sm text-gray-600">Edit & hapus</p>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Recent Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Materials -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Materi Terbaru</h3>
                <a href="{{ route('admin.materi.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Lihat Semua →
                </a>
            </div>
            @if($stats['recent_materis']->count() > 0)
                <div class="space-y-3">
                    @foreach($stats['recent_materis'] as $materi)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-900 truncate">{{ $materi->title }}</h4>
                            <p class="text-xs text-gray-600">{{ $materi->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $materi->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $materi->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <a href="{{ route('admin.materi.edit', $materi) }}" class="text-blue-600 hover:text-blue-700 text-sm">
                                Edit
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm">Belum ada materi yang diunggah.</p>
            @endif
        </div>
        
        <!-- Recent Audio -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Audio Terbaru</h3>
                <a href="{{ route('admin.audio.index') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                    Lihat Semua →
                </a>
            </div>
            @if($stats['recent_audios']->count() > 0)
                <div class="space-y-3">
                    @foreach($stats['recent_audios'] as $audio)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-900 truncate">{{ $audio->title }}</h4>
                            <p class="text-xs text-gray-600">
                                {{ $audio->created_at->format('d M Y') }}
                                @if($audio->materi)
                                    · {{ $audio->materi->title }}
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $audio->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $audio->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <a href="{{ route('admin.audio.edit', $audio) }}" class="text-green-600 hover:text-green-700 text-sm">
                                Edit
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm">Belum ada audio yang diunggah.</p>
            @endif
        </div>
    </div>
    
    <!-- System Information -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-blue-900 mb-3">Informasi Sistem</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <h4 class="font-medium text-blue-800 mb-2">Platform Information</h4>
                <ul class="space-y-1 text-blue-700">
                    <li>• Platform dirancang untuk aksesibilitas tinggi</li>
                    <li>• Mendukung screen reader dan teknologi assistive</li>
                    <li>• Optimized untuk navigasi keyboard</li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-blue-800 mb-2">File Support</h4>
                <ul class="space-y-1 text-blue-700">
                    <li>• Materi: .txt, .doc, .docx (max 10MB)</li>
                    <li>• Audio: .mp3, .wav, .m4a (max 50MB)</li>
                    <li>• Auto file size detection dan duration</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
