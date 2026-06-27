<div class="bg-white/[0.02] border border-white/10 rounded-2xl p-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m-4 0h8m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
            <h3 class="text-[11px] font-semibold text-white/30 uppercase tracking-widest">Mic Effects</h3>
        </div>
        <div class="flex items-center gap-1.5">
            <button type="button" id="btn-mic-toggle"
                    class="text-[10px] font-semibold px-2.5 py-1 rounded-lg transition-all duration-200 bg-white/5 text-white/40 hover:text-white/60">
                OFF
            </button>
            <div class="relative" id="mic-themes-wrapper">
                <button type="button" id="btn-mic-themes"
                        class="p-1.5 rounded-lg text-white/20 hover:text-white/60 hover:bg-white/5 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </button>
                <div id="mic-themes-popover" class="absolute right-0 bottom-full mb-2 w-44 bg-[#1a1a1a] border border-white/10 rounded-xl p-1.5 shadow-2xl opacity-0 pointer-events-none transition-all duration-200 scale-95 origin-bottom-right hidden">
                    <div class="text-[10px] text-white/30 font-semibold uppercase tracking-widest px-2 py-1.5">Theme</div>
                    <div id="mic-theme-none" class="mic-theme-option flex items-center gap-2 px-2 py-1.5 rounded-lg text-xs text-white/50 hover:text-white hover:bg-white/5 cursor-pointer transition-all" data-theme="none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        None
                    </div>
                    <div id="mic-theme-church" class="mic-theme-option flex items-center gap-2 px-2 py-1.5 rounded-lg text-xs text-white/50 hover:text-white hover:bg-white/5 cursor-pointer transition-all" data-theme="church">
                        <span>⛪</span> Church
                    </div>
                    <div id="mic-theme-concert" class="mic-theme-option flex items-center gap-2 px-2 py-1.5 rounded-lg text-xs text-white/50 hover:text-white hover:bg-white/5 cursor-pointer transition-all" data-theme="concert">
                        <span>🎵</span> Concert Hall
                    </div>
                    <div id="mic-theme-echo" class="mic-theme-option flex items-center gap-2 px-2 py-1.5 rounded-lg text-xs text-white/50 hover:text-white hover:bg-white/5 cursor-pointer transition-all" data-theme="echo">
                        <span>🔊</span> Echo
                    </div>
                    <div id="mic-theme-karaoke" class="mic-theme-option flex items-center gap-2 px-2 py-1.5 rounded-lg text-xs text-white/50 hover:text-white hover:bg-white/5 cursor-pointer transition-all" data-theme="karaoke">
                        <span>🎤</span> Karaoke
                    </div>
                    <div id="mic-theme-radio" class="mic-theme-option flex items-center gap-2 px-2 py-1.5 rounded-lg text-xs text-white/50 hover:text-white hover:bg-white/5 cursor-pointer transition-all" data-theme="radio">
                        <span>📻</span> Radio
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
