<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SongController extends Controller
{
    private function isAjax(Request $request): bool
    {
        return $request->wantsJson() || $request->ajax();
    }

    public function index(Request $request): View
    {
        $query = Song::alphabetical();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist', 'like', "%{$search}%");
            });
        }

        $songs = $query->paginate(20);

        return view('songs.index', compact('songs', 'search'));
    }

    public function create(): View
    {
        return view('songs.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'youtube_url' => ['required', 'string', 'max:255'],
        ]);

        Song::create($validated);

        if ($this->isAjax($request)) {
            return response()->json(['success' => true, 'message' => 'Song added successfully!']);
        }

        $redirect = $request->input('_redirect', 'songs.index');

        return redirect()->route($redirect)->with('success', 'Song added successfully!');
    }

    public function destroy(Request $request, Song $song): RedirectResponse|JsonResponse
    {
        $title = $song->title;

        // check if currently playing
        $isPlaying = $song->queueItems()
            ->where('status', 'playing')
            ->exists();

        if ($isPlaying) {
            if ($this->isAjax($request)) {
                return response()->json(['error' => 'Cannot delete a song that is currently playing.'], 409);
            }
            return back()->with('error', 'Cannot delete a song that is currently playing.');
        }

        $song->delete();

        if ($this->isAjax($request)) {
            return response()->json(['success' => true, 'message' => "\"{$title}\" deleted successfully!"]);
        }

        return back()->with('success', "\"{$title}\" deleted successfully!");
    }

    public function importJson(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'songs' => 'required|array|min:1',
            'songs.*.title' => 'required|string|max:255',
            'songs.*.artist' => 'required|string|max:255',
            'songs.*.url' => 'required|string|max:255',
        ]);

        $imported = 0;
        $skipped = 0;

        foreach ($validated['songs'] as $song) {
            $youtubeUrl = $song['url'];

            if (Song::where('youtube_url', $youtubeUrl)->exists()) {
                $skipped++;
                continue;
            }

            Song::create([
                'title' => $song['title'],
                'artist' => $song['artist'],
                'youtube_url' => $youtubeUrl,
            ]);

            $imported++;
        }

        $parts = ["Imported {$imported} song(s)"];
        if ($skipped) {
            $parts[] = "{$skipped} skipped (duplicates)";
        }

        return response()->json([
            'success' => true,
            'message' => implode(', ', $parts) . '.',
            'imported' => $imported,
            'skipped' => $skipped,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = Song::alphabetical();

        if ($q = $request->get('q')) {
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('title', 'like', "%{$q}%")
                    ->orWhere('artist', 'like', "%{$q}%");
            });
        }

        $songs = $query->get()->map(fn ($song) => [
            'id' => $song->id,
            'song_number' => $song->song_number,
            'title' => $song->title,
            'artist' => $song->artist,
        ]);

        return response()->json($songs);
    }
}
