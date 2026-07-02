<?php

namespace App\Http\Controllers;

use App\Events\RoomClosed;
use App\Models\Room;
use App\Models\QueueItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function landing(): View
    {
        return view('rooms.landing');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'nickname' => 'required|string|max:50',
        ]);

        $room = Room::create([
            'name' => $request->name,
            'host_session' => session()->getId(),
        ]);
        session(['room_nickname' => $request->nickname]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'room' => ['code' => $room->code, 'url' => $room->url],
            ]);
        }

        return redirect()->route('rooms.show', $room->code);
    }

    public function join(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'code' => 'required|string|size:6|exists:rooms,code',
            'nickname' => 'required|string|max:50',
        ]);

        $room = Room::where('code', strtoupper($request->code))->firstOrFail();
        session(['room_nickname' => $request->nickname]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'room' => ['code' => $room->code, 'url' => $room->url],
            ]);
        }

        return redirect()->route('rooms.show', $room->code);
    }

    public function show(Request $request, Room $room): View
    {
        $current = QueueItem::playing()->forRoom($room)->with('song')->first();
        $queue = QueueItem::waiting()->forRoom($room)->with('song')->get();

        $isHost = session()->getId() === $room->host_session;

        return view('rooms.show', compact('room', 'current', 'queue', 'isHost'));
    }

    public function nowPlaying(Request $request, Room $room): array
    {
        $current = QueueItem::playing()->forRoom($room)->with('song')->first();

        if (!$current) {
            $current = QueueItem::waiting()->forRoom($room)->with('song')->orderBy('position')->first();
            if ($current) {
                $current->update(['status' => 'playing']);
            }
        }

        $queue = QueueItem::waiting()->forRoom($room)->with('song')->orderBy('position')->get();

        return [
            'current' => $current ? [
                'id' => $current->id,
                'song_id' => $current->song_id,
                'title' => $current->song->title,
                'artist' => $current->song->artist,
                'youtube_url' => $current->song->youtube_url,
                'video_id' => $this->extractYouTubeId($current->song->youtube_url),
                'added_by' => $current->added_by,
            ] : null,
            'queue' => $queue->map(fn($item) => [
                'id' => $item->id,
                'title' => $item->song->title,
                'artist' => $item->song->artist,
                'position' => $item->position,
                'added_by' => $item->added_by,
            ]),
        ];
    }

    public function leaderboard(Request $request, Room $room): JsonResponse
    {
        $scores = QueueItem::forRoom($room)
            ->whereNotNull('score')
            ->where('status', 'completed')
            ->get()
            ->groupBy('added_by')
            ->map(function ($items, $user) {
                return [
                    'user' => $user,
                    'score' => $items->sum('score'),
                    'songs' => $items->count(),
                ];
            })
            ->sortByDesc('score')
            ->values();

        return response()->json($scores);
    }

    public function close(Request $request, Room $room): RedirectResponse|JsonResponse
    {
        if (session()->getId() !== $room->host_session) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Unauthorized.'], 403);
            }
            return redirect()->route('rooms.landing')->with('error', 'Only the host can close the room.');
        }

        broadcast(new RoomClosed($room));

        $room->queueItems()->delete();
        $room->delete();

        return redirect()->route('rooms.landing')->with('success', 'Room closed.');
    }

    public function support(): View
    {
        return view('rooms.support');
    }

    public function supportSubmit(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $subject = 'Bug Report from ' . $request->name;
        $body = "Name: {$request->name}\nEmail: {$request->email}\n\n{$request->message}";

        $mailto = 'mailto:anthony.esquilona09@gmail.com?subject=' . rawurlencode($subject) . '&body=' . rawurlencode($body);

        return redirect()->away($mailto);
    }

    private function extractYouTubeId(string $url): ?string
    {
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        return $params['v'] ?? null;
    }
}
