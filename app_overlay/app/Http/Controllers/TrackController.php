<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        // 6th and beyond, paginated
        $pageSize = (int)($request->query('per_page', 10));
        $query = Track::orderBy('plays', 'desc')->orderBy('id');
        $top5Ids = $query->take(5)->pluck('id');
        $rest = Track::whereNotIn('id', $top5Ids)->orderBy('plays', 'desc')->orderBy('id')->paginate($pageSize);
        return response()->json($rest);
    }

    public function top5()
    {
        $tracks = Track::orderBy('plays','desc')->orderBy('id')->take(5)->get();
        return response()->json($tracks);
    }

    public function show(Track $track)
    {
        return response()->json($track);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'youtube_url' => ['required','url'],
            'plays' => ['nullable','integer','min:0']
        ]);
        $track = Track::create($data);
        return response()->json($track, 201);
    }

    public function update(Request $request, Track $track)
    {
        $data = $request->validate([
            'title' => ['sometimes','string','max:255'],
            'youtube_url' => ['sometimes','url'],
            'plays' => ['sometimes','integer','min:0']
        ]);
        $track->update($data);
        return response()->json($track);
    }

    public function destroy(Track $track)
    {
        $track->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
