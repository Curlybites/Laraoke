<?php

namespace App\Http\Controllers;

use App\Models\QueueItem;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    private function isAjax(Request $request): bool
    {
        return $request->wantsJson() || $request->ajax();
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate(['song_number' => 'required|numeric']);
        // dd($request->all());
        $song = Song::where('song_number', $request->song_number)->first();

        if (! $song) {
            if ($this->isAjax($request)) {
                return response()->json(['error' => 'Song not found.'], 404);
            }
            return back()->with('error', 'Song not found.');
        }

        $alreadyQueued = QueueItem::where('song_id', $song->id)
            ->whereIn('status', ['waiting', 'playing'])
            ->exists();

        if ($alreadyQueued) {
            if ($this->isAjax($request)) {
                return response()->json(['error' => 'Song is already in the queue.'], 409);
            }
            return back()->with('error', 'Song is already in the queue.');
        }

        QueueItem::create([
            'song_id' => $song->id,
            'status' => 'waiting',
        ]);

        if ($this->isAjax($request)) {
            return response()->json(['success' => true, 'message' => "{$song->title} added to queue!"]);
        }

        return back()->with('success', "{$song->title} added to queue!");
    }

    public function next(Request $request): RedirectResponse|JsonResponse
    {
        $current = QueueItem::playing()->first();

        if ($current) {
            $current->update(['status' => 'completed']);
        }

        $next = QueueItem::waiting()->first();

        if ($next) {
            $next->update(['status' => 'playing']);
        }

        if ($this->isAjax($request)) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    public function remove(Request $request, QueueItem $queueItem): RedirectResponse|JsonResponse
    {
        if ($queueItem->status !== 'playing') {
            $queueItem->delete();
        }

        if ($this->isAjax($request)) {
            return response()->json(['success' => true]);
        }

        return back();
    }
}
