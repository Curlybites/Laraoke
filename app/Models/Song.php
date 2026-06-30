<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Song extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'artist', 'youtube_url'];

    public function queueItems(): HasMany
    {
        return $this->hasMany(QueueItem::class);
    }
}
