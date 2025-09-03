<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use App\Models\Track;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    public function index()
    {
        return response()->json(Suggestion::latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'youtube_url' => ['required','url']
        ]);
        $data['status'] = 'pending';
        $s = Suggestion::create($data);
        return response()->json($s, 201);
    }

    public function approve(Suggestion $suggestion)
    {
        $suggestion->update(['status' => 'approved']);
        // Optionally create a track from approved suggestion
        Track::firstOrCreate(
            ['title' => $suggestion->title],
            ['youtube_url' => $suggestion->youtube_url, 'plays' => 0]
        );
        return response()->json(['message' => 'Approved']);
    }

    public function reject(Suggestion $suggestion)
    {
        $suggestion->update(['status' => 'rejected']);
        return response()->json(['message' => 'Rejected']);
    }
}
