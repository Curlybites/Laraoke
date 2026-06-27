<div class="flex items-center justify-center gap-2">
    <button id="btn-stop"
            class="flex items-center gap-1.5 px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-xs text-white/60 hover:text-white transition-all duration-200">
        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 6h12v12H6z"/></svg>
        Stop
    </button>

    <form id="next-form" class="js-ajax inline" action="{{ route('queue.next') }}" method="POST" novalidate>
        @csrf
        <button type="submit"
                class="flex items-center gap-1.5 px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-xs text-white/60 hover:text-white transition-all duration-200">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
            Next
        </button>
    </form>

    <button id="btn-speed"
            class="px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-xs text-white/60 hover:text-white transition-all duration-200"
            data-speed="1">
        1x
    </button>
</div>
