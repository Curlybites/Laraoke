<div class="flex items-center gap-2">
    <button id="btn-stop"
            class="press-effect flex items-center gap-1.5 px-3.5 py-2 glass rounded-full text-xs text-white/50 hover:text-white hover:bg-red-500/10 transition-all duration-200">
        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 6h12v12H6z"/></svg>
        Stop
    </button>

    @if(isset($room))
    <form id="next-form" class="js-ajax inline" action="{{ route('rooms.queue.next', $room->code) }}" method="POST" novalidate>
        @csrf
        <button type="submit"
                class="press-effect flex items-center gap-1.5 px-3.5 py-2 glass rounded-full text-xs text-white/50 hover:text-white transition-all duration-200">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
            Next
        </button>
    </form>
    @else
    <form id="next-form" class="js-ajax inline" action="{{ route('queue.next') }}" method="POST" novalidate>
        @csrf
        <button type="submit"
                class="press-effect flex items-center gap-1.5 px-3.5 py-2 glass rounded-full text-xs text-white/50 hover:text-white transition-all duration-200">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
            Next
        </button>
    </form>
    @endif

    <button id="btn-speed"
            class="press-effect px-3.5 py-2 glass rounded-full text-xs text-white/50 hover:text-white transition-all duration-200"
            data-speed="1">
        1x
    </button>
</div>
