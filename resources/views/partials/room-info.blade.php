<div class="flex items-center justify-between bg-white/[0.02] border border-white/10 rounded-2xl px-4 py-3 mb-4">
    <div class="flex items-center gap-3">
        <div>
            <p class="text-[10px] text-white/30 uppercase tracking-widest font-semibold">Room</p>
            <p class="text-lg font-bold font-mono tracking-[0.25em] text-green-400">{{ $room->code }}</p>
        </div>
        @if ($room->name)
            <span class="text-xs text-white/40 hidden sm:inline">— {{ $room->name }}</span>
        @endif
    </div>
    <div class="flex items-center gap-2">
        <button type="button" id="btn-show-qr"
                class="px-3 py-1.5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-xs text-white/60 hover:text-white transition-all duration-200 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            QR Code
        </button>
        <button type="button" id="btn-copy-link"
                class="px-3 py-1.5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-xs text-white/60 hover:text-white transition-all duration-200 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            Copy Link
        </button>
    </div>
</div>

{{-- QR Modal --}}
<div id="qrModalOverlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300 cursor-pointer" onclick="closeQRModal()">
    <div id="qrModalContent" class="bg-[#111] border border-white/10 rounded-2xl p-6 text-center max-w-xs mx-4 transform scale-90 transition-transform duration-300 cursor-default" onclick="event.stopPropagation()">
        <p class="text-xs text-white/40 uppercase tracking-widest font-semibold mb-1">Scan to Join</p>
        <p class="font-mono text-lg tracking-[0.25em] text-green-400 mb-4">{{ $room->code }}</p>
        <div id="qrcode" class="flex justify-center mb-4"></div>
        <p class="text-[10px] text-white/30 break-all">{{ url()->current() }}</p>
        <button type="button" onclick="closeQRModal()"
                class="mt-4 px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-xs text-white/60 hover:text-white transition-all">
            Close
        </button>
    </div>
</div>
