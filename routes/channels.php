<?php

use App\Models\Room;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('room.{code}', function ($user, $code) {
    return Room::where('code', $code)->exists();
});
