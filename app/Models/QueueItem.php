<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueItem extends Model
{
    use HasFactory;

    protected $fillable = ['song_id', 'status', 'position'];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (QueueItem $item) {
            $item->position = static::max('position') + 1;
        });
    }

    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class);
    }

    public function scopeWaiting($query): void
    {
        $query->where('status', 'waiting')->orderBy('position');
    }

    public function scopePlaying($query): void
    {
        $query->where('status', 'playing');
    }

    public function scopeCompleted($query): void
    {
        $query->where('status', 'completed');
    }
}
