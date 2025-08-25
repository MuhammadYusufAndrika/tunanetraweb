<?php

namespace App\Http\Controllers;

use App\Models\Audio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AudioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Audio::with('materi')->active();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('materi', function ($mq) use ($search) {
                        $mq->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $audios = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('audio.index', compact('audios'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Audio $audio)
    {
        if (!$audio->is_active) {
            abort(404);
        }

        $audio->load('materi');

        return view('audio.show', compact('audio'));
    }

    /**
     * Download the audio file.
     */
    public function download(Audio $audio)
    {
        if (!$audio->is_active || !Storage::exists($audio->file_path)) {
            abort(404);
        }

        return Storage::download($audio->file_path, $audio->title . '.mp3');
    }

    /**
     * Stream the audio file.
     */
    public function stream(Audio $audio)
    {
        if (!$audio->is_active || !Storage::exists($audio->file_path)) {
            abort(404);
        }

        return Storage::response($audio->file_path);
    }
}
