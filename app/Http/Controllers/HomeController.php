<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Audio;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMateris = Materi::active()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $featuredAudios = Audio::with('materi')
            ->active()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('home', compact('featuredMateris', 'featuredAudios'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        if (empty($query)) {
            return redirect()->route('home');
        }

        // Search materials
        $materis = Materi::active()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Search audios
        $audios = Audio::with('materi')
            ->active()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhereHas('materi', function ($mq) use ($query) {
                        $mq->where('title', 'like', "%{$query}%");
                    });
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('search', compact('materis', 'audios', 'query'));
    }
}
