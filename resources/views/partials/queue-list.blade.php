<div id="queue-items" class="space-y-1">
    @forelse ($queue as $item)
        <div class="flex items-center gap-2 bg-white/[0.03] rounded-lg px-3 py-2 group">
            <span class="text-[11px] font-mono text-white/20 w-8 shrink-0">{{ sprintf('%04d', $item->song->song_number) }}</span>
            <div class="flex-1 min-w-0">
                <p class="text-[13px] font-medium text-white/80 truncate leading-tight">{{ $item->song->title }}</p>
                <p class="text-[11px] text-white/40 truncate leading-tight">{{ $item->song->artist }}</p>
            </div>
            <form action="{{ route('queue.remove', $item) }}" method="POST" class="js-ajax opacity-0 group-hover:opacity-100 transition-opacity shrink-0" novalidate>
                @csrf
                @method('DELETE')
                <button type="submit" class="text-white/20 hover:text-red-400 transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </form>
        </div>
    @empty
        <p id="queue-empty" class="text-[11px] text-white/20 text-center py-6">Queue is empty</p>
    @endforelse
</div>
