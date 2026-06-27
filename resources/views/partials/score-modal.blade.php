<div id="celebrationOverlay"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-500 cursor-pointer"
     onclick="dismissCelebration()">
    <div class="text-center px-6 py-12 max-w-lg mx-auto select-none transform scale-90 transition-transform duration-500" id="celebrationContent">
        <div class="text-6xl mb-6 space-x-2 animate-bounce" id="celebrationEmojis">
            🎊 ✨ ⭐ 🎉
        </div>

        <h2 class="text-5xl font-black mb-4 bg-gradient-to-r from-yellow-300 via-pink-400 to-yellow-300 bg-clip-text text-transparent animate-pulse">
            HOORAY!
        </h2>

        <div class="mb-4">
            <p id="celebration-title" class="text-2xl font-bold text-white"></p>
            <p id="celebration-artist" class="text-sm text-white/50 mt-1"></p>
        </div>

        <div class="inline-block px-8 py-3 rounded-2xl bg-gradient-to-r from-yellow-500/20 to-pink-500/20 border border-yellow-400/30 mb-6">
            <p id="celebrationRating" class="text-2xl font-bold bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">
                ★ EXCELLENT!
            </p>
        </div>

        <p class="text-xs text-white/30">
            Next song starting... <span id="celebrationTimer" class="font-mono text-white/50">3</span>s
        </p>

        <p class="text-[10px] text-white/20 mt-3">Click anywhere to skip</p>
    </div>
</div>
