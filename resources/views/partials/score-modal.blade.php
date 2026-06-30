<div id="celebrationOverlay"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-2xl opacity-0 pointer-events-none transition-all duration-500 cursor-pointer"
     onclick="dismissCelebration()">
    <div class="text-center px-8 py-14 max-w-lg mx-auto select-none transform scale-90 transition-transform duration-500" id="celebrationContent">

        {{-- Radial burst bg --}}
        <div class="absolute inset-0 pointer-events-none opacity-30 rounded-3xl"
             style="background: radial-gradient(circle at 50% 30%, rgba(34,197,94,0.3) 0%, transparent 70%);"></div>

        {{-- Confetti container --}}
        <div id="confetti-container" class="absolute inset-0 overflow-hidden pointer-events-none rounded-3xl"></div>

        {{-- Score number (animated) --}}
        <div class="relative mb-6">
            <div class="text-7xl font-black text-transparent bg-clip-text bg-gradient-to-b from-green-300 to-green-500">
                <span id="celebration-score">0</span>
            </div>
            <p class="text-[10px] text-green-400/50 uppercase tracking-[0.2em] font-bold mt-1">Score</p>
        </div>

        {{-- Rating --}}
        <div class="relative mb-6">
            <div class="inline-block px-6 py-2 rounded-full bg-green-500/10 border border-green-500/20 mb-3">
                <p id="celebrationRating" class="text-lg font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-300 to-emerald-300">
                    ★ EXCELLENT!
                </p>
            </div>
        </div>

        {{-- Song info --}}
        <div class="relative mb-8">
            <p id="celebration-title" class="text-2xl font-bold text-white"></p>
            <p id="celebration-artist" class="text-sm text-white/40 mt-1"></p>
        </div>

        {{-- Circular timer --}}
        <div class="relative flex flex-col items-center gap-3">
            <div class="relative w-14 h-14">
                <svg class="w-14 h-14 -rotate-90" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="3"/>
                    <circle id="timer-ring" cx="18" cy="18" r="15" fill="none"
                            stroke="#22c55e" stroke-width="3" stroke-dasharray="94.25"
                            stroke-dashoffset="94.25" stroke-linecap="round"
                            style="transition: stroke-dashoffset 3s linear"/>
                </svg>
                <span id="celebrationTimer" class="absolute inset-0 flex items-center justify-center text-sm font-bold text-white/60 font-mono">3</span>
            </div>
            <p class="text-[10px] text-white/20">Next song starting...</p>
        </div>

        <p class="relative text-[10px] text-white/10 mt-6">Click anywhere to skip</p>
    </div>
</div>
