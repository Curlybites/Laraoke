<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Song extends Model
{
    use HasFactory;

    protected $fillable = ['song_number', 'title', 'artist', 'youtube_url'];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Song $song) {
            $song->song_number = static::max('song_number') + 1;
        });
    }

    public function scopeAlphabetical($query): void
    {
        $query->orderBy('title');
    }

    public function queueItems(): HasMany
    {
        return $this->hasMany(QueueItem::class);
    }
}
