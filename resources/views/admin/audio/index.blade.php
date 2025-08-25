@extends('admin.layout')

@section('title', 'Kelola Audio Pembelajaran')

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="p-4 sm:p-6 flex justify-between items-center border-b">
        <h2 class="text-xl font-bold text-gray-800">Daftar Audio Pembelajaran</h2>
        <a href="{{ route('admin.audio.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Audio
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 mx-4 mt-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(count($audios) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Materi Terkait</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($audios as $audio)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $audio->title }}</div>
                            <div class="text-sm text-gray-500">{{ Str::limit($audio->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $audio->materi ? $audio->materi->title : '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $audio->duration_formatted }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $audio->file_size_formatted }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $audio->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $audio->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.audio.edit', $audio->id) }}" class="text-indigo-600 hover:text-indigo-900" aria-label="Edit audio {{ $audio->title }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                    </svg>
                                </a>
                                
                                <button type="button" onclick="confirmDelete('{{ $audio->id }}', '{{ $audio->title }}')" class="text-red-600 hover:text-red-900" aria-label="Hapus audio {{ $audio->title }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                
                                <a href="{{ route('audio.show', $audio->id) }}" target="_blank" class="text-blue-600 hover:text-blue-900" aria-label="Lihat audio {{ $audio->title }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                                
                                <button type="button" onclick="toggleStatus('{{ $audio->id }}', {{ $audio->is_active ? 'false' : 'true' }})" class="text-gray-600 hover:text-gray-900" aria-label="{{ $audio->is_active ? 'Nonaktifkan' : 'Aktifkan' }} audio {{ $audio->title }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            
                            <form id="delete-form-{{ $audio->id }}" action="{{ route('admin.audio.destroy', $audio->id) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                            
                            <form id="status-form-{{ $audio->id }}" action="{{ route('admin.audio.toggle-status', $audio->id) }}" method="POST" class="hidden">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_active" id="status-{{ $audio->id }}">
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t">
            {{ $audios->links() }}
        </div>
    @else
        <div class="p-6 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada audio</h3>
            <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan audio pembelajaran baru</p>
            <div class="mt-6">
                <a href="{{ route('admin.audio.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Tambah Audio Baru
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete(id, title) {
        if (confirm(`Anda yakin ingin menghapus audio "${title}"? Tindakan ini tidak dapat dibatalkan.`)) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
    
    function toggleStatus(id, newStatus) {
        const statusText = newStatus ? 'mengaktifkan' : 'menonaktifkan';
        if (confirm(`Anda yakin ingin ${statusText} audio ini?`)) {
            document.getElementById(`status-${id}`).value = newStatus;
            document.getElementById(`status-form-${id}`).submit();
        }
    }
</script>
@endsection
