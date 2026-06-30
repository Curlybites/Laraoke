<?php

namespace App\Http\Controllers;

use App\Events\QueueUpdated;
use App\Models\QueueItem;
use App\Models\Room;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class QueueController extends Controller
{
    private function isAjax(Request $request): bool
    {
        return $request->wantsJson() || $request->ajax();
    }

    private function isHost(Request $request, Room $room): bool
    {
        return $request->session()->getId() === $room->host_session;
    }

    public function add(Request $request, Room $room): RedirectResponse|JsonResponse
    {
        $request->validate([
            'video_id' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
        ]);

        $nickname = session('room_nickname');

        $youtubeUrl = 'https://www.youtube.com/watch?v=' . $request->video_id;
        $artist = $request->artist ?: 'Unknown Artist';

        $song = Song::firstOrCreate(
            ['youtube_url' => $youtubeUrl],
            [
                'title' => $request->title,
                'artist' => $artist,
            ]
        );

        $alreadyQueued = QueueItem::forRoom($room)
            ->where('song_id', $song->id)
            ->whereIn('status', ['waiting', 'playing'])
            ->exists();

        if ($alreadyQueued) {
            return response()->json(['error' => 'Song is already in the queue.'], 409);
        }

        $videoCheck = Http::withoutVerifying()->get('https://www.googleapis.com/youtube/v3/videos', [
            'part' => 'status',
            'id' => $request->video_id,
            'key' => config('services.youtube.api_key'),
        ]);

        if ($videoCheck->successful()) {
            $item = $videoCheck->json('items.0');
            $embeddable = $item['status']['embeddable'] ?? false;
            if (!$embeddable) {
                return response()->json(['error' => 'This video cannot be played on this site due to the uploader\'s restrictions.'], 400);
            }
        }

        try {
            QueueItem::create([
                'room_id' => $room->id,
                'song_id' => $song->id,
                'status' => 'waiting',
                'added_by' => $nickname,
            ]);
        } catch (\Throwable $e) {
            Log::error('QueueItem create failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'queries' => DB::getQueryLog(),
            ]);
            if ($this->isAjax($request)) {
                return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
            }
            throw $e;
        }

        try {
            broadcast(new QueueUpdated($room));
        } catch (\Throwable $e) {
            Log::error('QueueUpdated broadcast failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'queries' => DB::getQueryLog(),
            ]);
            if ($this->isAjax($request)) {
                return response()->json(['error' => 'Broadcast error: ' . $e->getMessage()], 500);
            }
            throw $e;
        }

        if ($this->isAjax($request)) {
            return response()->json(['success' => true, 'message' => "{$song->title} added to queue!"]);
        }

        return back()->with('success', "{$song->title} added to queue!");
    }

    public function next(Request $request, Room $room): RedirectResponse|JsonResponse
    {
        if (!$this->isHost($request, $room)) {
            if ($this->isAjax($request)) {
                return response()->json(['error' => 'Only the host can skip songs.'], 403);
            }
            return back()->with('error', 'Only the host can skip songs.');
        }

        $current = QueueItem::playing()->forRoom($room)->first();

        if ($current) {
            $current->update(['status' => 'completed']);
        }

        $next = QueueItem::waiting()->forRoom($room)->orderBy('position')->first();

        if ($next) {
            $next->update(['status' => 'playing']);
        }

        broadcast(new QueueUpdated($room));

        if ($this->isAjax($request)) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    public function rate(Request $request, Room $room, QueueItem $queueItem): JsonResponse
    {
        if ($queueItem->room_id !== $room->id) {
            abort(404);
        }

        $request->validate(['score' => 'required|integer|min:1|max:100']);

        $queueItem->update(['score' => $request->score]);

        return response()->json(['success' => true]);
    }

    public function remove(Request $request, Room $room, QueueItem $queueItem): RedirectResponse|JsonResponse
    {
        if ($queueItem->room_id !== $room->id) {
            abort(404);
        }

        if ($queueItem->status !== 'playing') {
            $queueItem->delete();
        }

        broadcast(new QueueUpdated($room));

        if ($this->isAjax($request)) {
            return response()->json(['success' => true]);
        }

        return back();
    }
}
