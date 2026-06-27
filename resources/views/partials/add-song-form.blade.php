<form id="add-song-form" class="js-ajax space-y-2.5" action="{{ route('songs.store') }}" method="POST" novalidate>
    @csrf
    <input type="hidden" name="_redirect" value="player.index">
    <input type="text" name="title" placeholder="Song title" required
           class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-white/20 focus:outline-none focus:ring-1 focus:ring-cyan-500/50 focus:border-transparent transition-all">
    <input type="text" name="artist" placeholder="Artist" required
           class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-white/20 focus:outline-none focus:ring-1 focus:ring-cyan-500/50 focus:border-transparent transition-all">
    <input type="url" name="youtube_url" placeholder="YouTube URL" required
           class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-white/20 focus:outline-none focus:ring-1 focus:ring-cyan-500/50 focus:border-transparent transition-all">
    <button type="submit"
            class="w-full py-2 bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-400 hover:to-blue-400 rounded-lg text-xs font-semibold text-white transition-all duration-200 shadow-lg shadow-cyan-500/20">
        Add Song
    </button>
</form>
