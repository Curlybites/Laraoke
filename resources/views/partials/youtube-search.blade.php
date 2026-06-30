<div class="relative">
    <div class="glass rounded-[var(--radius-glass)] p-3 border border-white/[0.04]">
        <h3 class="text-[11px] font-semibold text-white/20 uppercase tracking-[0.15em] mb-2.5">YouTube Search</h3>
        <div class="relative">
            <input type="text" id="youtube-search-input" placeholder="Search YouTube..." maxlength="100"
                   class="w-full bg-white/5 border border-white/10 rounded-xl px-3.5 py-2.5 pr-9 text-sm text-white placeholder-white/20
                          focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500/30 transition-all duration-300">
            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/15 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    {{-- Dropdown results --}}
    <div id="youtube-results" class="hidden absolute left-0 right-0 z-50 mt-1 glass-elevated rounded-[var(--radius-glass)] overflow-hidden">
        <div class="max-h-[380px] overflow-y-auto hide-scrollbar p-1.5" id="youtube-results-list"></div>
    </div>

    {{-- Loading inside dropdown --}}
    <div id="youtube-loading" class="hidden absolute left-0 right-0 z-50 mt-1 glass-elevated rounded-[var(--radius-glass)] p-6">
        <div class="flex flex-col gap-2">
            <div class="skeleton h-14 w-full rounded-xl"></div>
            <div class="skeleton h-14 w-full rounded-xl"></div>
            <div class="skeleton h-14 w-3/4 rounded-xl"></div>
        </div>
    </div>
</div>
