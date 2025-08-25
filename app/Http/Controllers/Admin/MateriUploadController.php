<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriUploadController extends Controller
{
    public function index()
    {
        $materis = Materi::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.materi.index', compact('materis'));
    }

    public function create()
    {
        return view('admin.materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'material_file' => 'required|file|mimes:txt,doc,docx|max:10240', // 10MB max
        ]);

        $file = $request->file('material_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('materials', $filename, 'public');

        Materi::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'is_active' => true
        ]);

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil diunggah!');
    }

    public function edit(Materi $materi)
    {
        return view('admin.materi.edit', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'material_file' => 'nullable|file|mimes:txt,doc,docx|max:10240',
            'is_active' => 'boolean'
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => $request->has('is_active')
        ];

        if ($request->hasFile('material_file')) {
            // Delete old file
            if (Storage::exists('public/' . $materi->file_path)) {
                Storage::delete('public/' . $materi->file_path);
            }

            $file = $request->file('material_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('materials', $filename, 'public');

            $data['file_path'] = $path;
            $data['file_type'] = $file->getClientOriginalExtension();
            $data['file_size'] = $file->getSize();
        }

        $materi->update($data);

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy(Materi $materi)
    {
        // Delete file
        if (Storage::exists('public/' . $materi->file_path)) {
            Storage::delete('public/' . $materi->file_path);
        }

        $materi->delete();

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil dihapus!');
    }
}
