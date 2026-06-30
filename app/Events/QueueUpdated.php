<?php

namespace App\Events;

use App\Models\Room;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class QueueUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    public ?array $current;
    public array $queue;

    public function __construct(public Room $room)
    {
        $this->current = $this->buildCurrent();
        $this->queue = $this->buildQueue();
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('room.' . $this->room->code),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'current' => $this->current,
            'queue' => $this->queue,
        ];
    }

    private function buildCurrent(): ?array
    {
        $current = $this->room->queueItems()
            ->with('song')
            ->where('status', 'playing')
            ->first();

        if (!$current) {
            $current = $this->room->queueItems()
                ->with('song')
                ->where('status', 'waiting')
                ->orderBy('position')
                ->first();

            if ($current) {
                $current->update(['status' => 'playing']);
            }
        }

        return $current ? [
            'id' => $current->id,
            'song_id' => $current->song_id,
            'title' => $current->song->title,
            'artist' => $current->song->artist,
            'youtube_url' => $current->song->youtube_url,
            'video_id' => $this->extractYouTubeId($current->song->youtube_url),
            'added_by' => $current->added_by,
        ] : null;
    }

    private function buildQueue(): array
    {
        return $this->room->queueItems()
            ->with('song')
            ->where('status', 'waiting')
            ->orderBy('position')
            ->get()
            ->map(fn($item) => [
                'id' => $item->id,
                'title' => $item->song->title,
                'artist' => $item->song->artist,
                'position' => $item->position,
                'added_by' => $item->added_by,
            ])
            ->toArray();
    }

    private function extractYouTubeId(string $url): ?string
    {
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        return $params['v'] ?? null;
    }
}
