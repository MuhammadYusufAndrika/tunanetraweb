<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Audio;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use getID3;

class AudioUploadController extends Controller
{
    public function index()
    {
        $audios = Audio::with('materi')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.audio.index', compact('audios'));
    }

    public function create()
    {
        $materis = Materi::active()->orderBy('title')->get();
        return view('admin.audio.create', compact('materis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'audio_file' => 'required|file|mimes:mp3,wav,m4a|max:51200', // 50MB max
            'materi_id' => 'nullable|exists:materis,id'
        ]);

        $file = $request->file('audio_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('audios', $filename, 'public');

        // Get audio duration using getID3 (if available)
        $duration = null;
        try {
            if (class_exists('getID3')) {
                $getID3 = new getID3;
                $fileInfo = $getID3->analyze(Storage::path('public/' . $path));
                $duration = isset($fileInfo['playtime_seconds']) ? (int) $fileInfo['playtime_seconds'] : null;
            }
        } catch (\Exception $e) {
            // Continue without duration if getID3 fails
        }

        Audio::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'duration' => $duration,
            'materi_id' => $request->materi_id,
            'is_active' => true
        ]);

        return redirect()->route('admin.audio.index')
            ->with('success', 'Audio berhasil diunggah!');
    }

    public function edit(Audio $audio)
    {
        $materis = Materi::active()->orderBy('title')->get();
        return view('admin.audio.edit', compact('audio', 'materis'));
    }

    public function update(Request $request, Audio $audio)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a|max:51200',
            'materi_id' => 'nullable|exists:materis,id',
            'is_active' => 'boolean'
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'materi_id' => $request->materi_id,
            'is_active' => $request->has('is_active')
        ];

        if ($request->hasFile('audio_file')) {
            // Delete old file
            if (Storage::exists('public/' . $audio->file_path)) {
                Storage::delete('public/' . $audio->file_path);
            }

            $file = $request->file('audio_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('audios', $filename, 'public');

            $data['file_path'] = $path;
            $data['file_size'] = $file->getSize();

            // Get new duration
            try {
                if (class_exists('getID3')) {
                    $getID3 = new getID3;
                    $fileInfo = $getID3->analyze(Storage::path('public/' . $path));
                    $data['duration'] = isset($fileInfo['playtime_seconds']) ? (int) $fileInfo['playtime_seconds'] : null;
                }
            } catch (\Exception $e) {
                // Continue without duration
            }
        }

        $audio->update($data);

        return redirect()->route('admin.audio.index')
            ->with('success', 'Audio berhasil diperbarui!');
    }

    public function destroy(Audio $audio)
    {
        // Delete file
        if (Storage::exists('public/' . $audio->file_path)) {
            Storage::delete('public/' . $audio->file_path);
        }

        $audio->delete();

        return redirect()->route('admin.audio.index')
            ->with('success', 'Audio berhasil dihapus!');
    }
    
    /**
     * Toggle the active status of the audio.
     */
    public function toggleStatus(Request $request, Audio $audio)
    {
        $audio->is_active = $request->is_active == "true";
        $audio->save();
        
        $status = $audio->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('admin.audio.index')
            ->with('success', "Audio berhasil {$status}!");
    }
}
