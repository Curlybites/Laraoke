<div id="importModalOverlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300">
    <div id="importModalContent" class="w-full max-w-lg mx-4 bg-[#151515] border border-white/10 rounded-2xl p-5 shadow-2xl transform scale-90 transition-transform duration-300">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[13px] font-semibold text-white/80">Import JSON Songs</h3>
            <button type="button" id="btn-close-import" class="text-white/20 hover:text-white/60 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <textarea id="json-import-textarea" placeholder="Paste JSON array here..." rows="6"
                  class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-xs text-white placeholder-white/20 focus:outline-none focus:ring-1 focus:ring-purple-500/50 focus:border-transparent transition-all font-mono resize-none mb-3"></textarea>
        <label class="flex items-center gap-2 text-xs text-white/30 cursor-pointer hover:text-white/50 transition-colors mb-3">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            Upload .json
            <input type="file" id="json-import-file" accept=".json" class="hidden">
        </label>
        <button type="button" id="btn-import-json"
                class="w-full py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-400 hover:to-pink-400 rounded-lg text-xs font-semibold text-white transition-all duration-200 shadow-lg shadow-purple-500/20">
            Import Songs
        </button>
    </div>
</div>
