<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class YouTubeController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $request->validate(['q' => 'required|string|max:100']);

        $response = Http::withoutVerifying()->get('https://www.googleapis.com/youtube/v3/search', [
            'part' => 'snippet',
            'q' => $request->q,
            'type' => 'video',
            'videoEmbeddable' => 'true',
            'videoSyndicated' => 'true',
            'maxResults' => 12,
            'key' => config('services.youtube.api_key'),
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'YouTube API request failed.'], 500);
        }

        $results = collect($response->json('items', []))->map(fn($item) => [
            'video_id' => $item['id']['videoId'],
            'title' => $item['snippet']['title'],
            'channel' => $item['snippet']['channelTitle'],
            'thumbnail' => $item['snippet']['thumbnails']['default']['url'] ?? null,
        ]);

        return response()->json($results);
    }

    public function popular(): JsonResponse
    {
        $songs = Song::select('songs.*', DB::raw('count(queue_items.id) as request_count'))
            ->join('queue_items', 'songs.id', '=', 'queue_items.song_id')
            ->groupBy('songs.id')
            ->orderByDesc('request_count')
            ->limit(12)
            ->get();

        return response()->json($songs->map(fn($song) => [
            'video_id' => $this->extractYouTubeId($song->youtube_url),
            'title' => $song->title,
            'channel' => $song->artist,
            'thumbnail' => $song->video_id
                ? 'https://img.youtube.com/vi/' . $this->extractYouTubeId($song->youtube_url) . '/default.jpg'
                : null,
            'request_count' => $song->request_count,
        ]));
    }

    private function extractYouTubeId(string $url): ?string
    {
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        return $params['v'] ?? null;
    }
}
