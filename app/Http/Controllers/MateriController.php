<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Materi::active();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $materis = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('materi.index', compact('materis'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Materi $materi)
    {
        if (!$materi->is_active) {
            abort(404);
        }

        $relatedAudios = $materi->audios()->active()->get();

        return view('materi.show', compact('materi', 'relatedAudios'));
    }

    /**
     * Download the material file.
     */
    public function download(Materi $materi)
    {
        if (!$materi->is_active || !Storage::exists($materi->file_path)) {
            abort(404);
        }

        return Storage::download($materi->file_path, $materi->title . '.' . $materi->file_type);
    }
}
