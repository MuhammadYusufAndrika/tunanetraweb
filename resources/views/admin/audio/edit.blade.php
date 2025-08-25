@extends('admin.layout')

@section('title', 'Edit Audio Pembelajaran')

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="p-4 sm:p-6 border-b">
        <h2 class="text-xl font-bold text-gray-800">Edit Audio Pembelajaran</h2>
    </div>

    <form action="{{ route('admin.audio.update', $audio->id) }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Form fields with accessibility -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700">Judul Audio <span class="text-red-600">*</span></label>
            <input type="text" name="title" id="title" value="{{ old('title', $audio->title) }}" required 
                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('title') border-red-500 @enderror"
                aria-describedby="title-error">
            @error('title')
                <p class="mt-2 text-sm text-red-600" id="title-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi <span class="text-red-600">*</span></label>
            <textarea name="description" id="description" rows="4" required
                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('description') border-red-500 @enderror"
                aria-describedby="description-error">{{ old('description', $audio->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-600" id="description-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">File Audio Saat Ini</label>
            <div class="bg-gray-50 p-4 rounded-md">
                <p class="text-sm font-medium text-gray-700">{{ basename($audio->file_path) }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $audio->file_size_formatted }} • {{ $audio->duration_formatted }}</p>
                <audio controls class="mt-3 w-full">
                    <source src="{{ asset('storage/' . $audio->file_path) }}" type="audio/mpeg">
                    Browser Anda tidak mendukung pemutaran audio.
                </audio>
            </div>
        </div>

        <div>
            <label for="audio_file" class="block text-sm font-medium text-gray-700">Ganti File Audio (Opsional)</label>
            <div class="mt-1 flex items-center">
                <label class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500 cursor-pointer">
                    <span id="file-name">Pilih file audio baru</span>
                    <input id="audio_file" name="audio_file" type="file" accept=".mp3,.wav,.m4a" class="sr-only" aria-describedby="audio_file-error"
                        onchange="document.getElementById('file-name').textContent = this.files[0].name">
                </label>
            </div>
            <p class="mt-1 text-xs text-gray-500" id="file_help">Maksimal 50MB. Format yang didukung: MP3, WAV, M4A. Biarkan kosong jika tidak ingin mengganti file audio.</p>
            @error('audio_file')
                <p class="mt-2 text-sm text-red-600" id="audio_file-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="materi_id" class="block text-sm font-medium text-gray-700">Materi Terkait (Opsional)</label>
            <select id="materi_id" name="materi_id" 
                class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                <option value="">-- Pilih Materi Terkait --</option>
                @foreach($materis as $materi)
                    <option value="{{ $materi->id }}" {{ old('materi_id', $audio->materi_id) == $materi->id ? 'selected' : '' }}>
                        {{ $materi->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $audio->is_active) ? 'checked' : '' }}
                        class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                    <label for="is_active" class="font-medium text-gray-700">Aktifkan</label>
                    <p class="text-gray-500">Audio dapat diakses oleh pengguna</p>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t flex items-center justify-between">
            <a href="{{ route('admin.audio.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Kembali
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- New audio preview section -->
<div class="mt-6 bg-white shadow-md rounded-lg overflow-hidden hidden" id="new-audio-preview-section">
    <div class="p-4 sm:p-6 border-b">
        <h3 class="text-lg font-bold text-gray-800">Preview Audio Baru</h3>
    </div>
    <div class="p-4 sm:p-6 text-center" id="new-audio-preview-container">
        <audio controls id="new-audio-preview" class="w-full">
            <p>Browser Anda tidak mendukung pemutaran audio.</p>
        </audio>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('audio_file').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const file = e.target.files[0];
            
            // Update file name display
            document.getElementById('file-name').textContent = file.name;
            
            // Check if file is audio
            if (file.type.startsWith('audio/')) {
                const previewSection = document.getElementById('new-audio-preview-section');
                const audioPreview = document.getElementById('new-audio-preview');
                
                // Create object URL for preview
                const objectUrl = URL.createObjectURL(file);
                audioPreview.src = objectUrl;
                
                // Show preview section
                previewSection.classList.remove('hidden');
                
                // Clean up object URL when done
                audioPreview.onload = function() {
                    URL.revokeObjectURL(objectUrl);
                }
            }
        }
    });
</script>
@endsection
