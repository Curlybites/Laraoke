<?php

namespace App\Http\Controllers;

use App\Models\QueueItem;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlayerController extends Controller
{
    public function index(Request $request): View
    {
        $current = QueueItem::playing()->with('song')->first();
        $queue = QueueItem::waiting()->with('song')->get();

        $songsQuery = Song::alphabetical();
        if ($search = $request->get('search')) {
            $songsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist', 'like', "%{$search}%");
            });
        }
        $songs = $songsQuery->get();

        return view('player.index', compact('current', 'queue', 'songs', 'search'));
    }

    public function nowPlaying(): array
    {
        $current = QueueItem::playing()->with('song')->first();

        if (! $current) {
            $current = QueueItem::waiting()->with('song')->first();
            if ($current) {
                $current->update(['status' => 'playing']);
            }
        }

        $queue = QueueItem::waiting()->with('song')->get();

        return [
            'current' => $current ? [
                'id' => $current->id,
                'song_id' => $current->song_id,
                'song_number' => $current->song->song_number,
                'title' => $current->song->title,
                'artist' => $current->song->artist,
                'youtube_url' => $current->song->youtube_url,
                'video_id' => $this->extractYouTubeId($current->song->youtube_url),
            ] : null,
            'queue' => $queue->map(fn ($item) => [
                'id' => $item->id,
                'song_number' => $item->song->song_number,
                'title' => $item->song->title,
                'artist' => $item->song->artist,
                'position' => $item->position,
            ]),
        ];
    }

    private function extractYouTubeId(string $url): ?string
    {
        parse_str(parse_url($url, PHP_URL_QUERY), $params);

        return $params['v'] ?? null;
    }
}
