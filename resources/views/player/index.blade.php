@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row gap-4 h-full">

    {{-- LEFT: Song Library --}}
    <div class="lg:w-72 shrink-0 lg:max-h-[calc(100vh-6rem)] lg:overflow-y-auto scrollbar-thin">
        <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-3">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-[11px] font-semibold text-white/30 uppercase tracking-widest">Song Library</h3>
                <span class="text-[10px] text-white/20 font-mono">{{ $songs->count() }} songs</span>
            </div>
            @include('partials.song-list')
        </div>
    </div>

    {{-- CENTER: Player --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <div id="now-playing" class="bg-gradient-to-br from-white/[0.03] to-white/[0.01] backdrop-blur-xl rounded-2xl border border-white/10 overflow-hidden">
            <div class="p-4 lg:p-5">

                {{-- Empty state --}}
                <div id="player-empty" class="py-16 text-center">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-cyan-500/10 to-pink-500/10 flex items-center justify-center ring-1 ring-white/5">
                        <svg class="w-10 h-10 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-sm text-white/30">No song playing</p>
                    <p class="text-xs text-white/20 mt-1">Queue a song to start the karaoke</p>
                </div>

                {{-- Active player --}}
                <div id="player-active" class="hidden">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p id="player-song-number" class="text-[10px] font-mono text-white/20 mb-0.5"></p>
                            <h3 id="player-title" class="text-lg font-semibold text-white leading-tight"></h3>
                            <p id="player-artist" class="text-sm text-white/50"></p>
                        </div>
                        <span id="playing-indicator" class="flex items-center gap-1.5 text-[10px] text-emerald-400 opacity-0 transition-opacity shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            PLAYING
                        </span>
                    </div>

                    <div id="youtube-player" class="aspect-video rounded-xl overflow-hidden bg-black/50 mb-3 shadow-2xl shadow-black/50"></div>

                    @include('partials.player-controls')
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: Queue + Add Song --}}
    <div class="lg:w-80 shrink-0 lg:max-h-[calc(100vh-6rem)] lg:overflow-y-auto scrollbar-thin">
        <div class="space-y-3">

            {{-- Quick Queue --}}
            <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-4">
                <h3 class="text-[11px] font-semibold text-white/30 uppercase tracking-widest mb-3">Quick Queue</h3>
                <div class="flex gap-2">
                    <input type="number" id="quick-queue-input" placeholder="Song #" min="1"
                           class="flex-1 bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-white/20 focus:outline-none focus:ring-1 focus:ring-cyan-500/50 focus:border-transparent transition-all">
                    <button type="button" data-quick-queue
                            class="px-3 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-400 hover:to-blue-400 rounded-lg text-xs font-semibold text-white transition-all duration-200 shadow-lg shadow-cyan-500/20">
                        Queue
                    </button>
                </div>
            </div>

            {{-- Up Next --}}
            <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-[11px] font-semibold text-white/30 uppercase tracking-widest">Up Next</h3>
                    <span id="queue-count" class="text-[10px] text-white/20 font-mono"></span>
                </div>
                @include('partials.queue-list')
            </div>

            {{-- Mic Effects --}}
            @include('partials.mic-controls')

            {{-- Add Song --}}
            <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-4">
                <h3 class="text-[11px] font-semibold text-white/30 uppercase tracking-widest mb-3">Add Song</h3>
                @include('partials.add-song-form')
            </div>

        </div>
    </div>

</div>

@include('partials.score-modal')

{{-- Toast notification --}}
<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[60] px-5 py-2.5 rounded-xl text-xs font-semibold shadow-2xl transition-all duration-300 opacity-0 pointer-events-none translate-y-4"></div>

<script>
    window.KARAOKE = {
        currentQueueId: null,
        player: null,
        isPlaying: false,
    };
</script>
@endsection
