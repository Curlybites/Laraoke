<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Room {{ $room->code }} - Laraoke</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media (max-width: 1024px) {
            .host-main-layout { flex-direction: column !important; }
            .host-video-container { aspect-ratio: 16/9; width: 100%; min-height: 250px; flex: none !important; }
            .host-sidebar { max-height: 400px; width: 100% !important; }
            .host-header-info { flex-direction: column; align-items: flex-end; gap: 10px !important; }
        }
    </style>
</head>
<body>

@if ($isHost)
{{-- =========== HOST VIEW =========== --}}
<div class="flex flex-col" style="height:100vh;background:var(--color-surface)">

    {{-- Header --}}
    <header class="glass flex items-center justify-between px-5 py-3 shrink-0 rounded-none border-b border-white/[0.04] border-t-0 border-l-0 border-r-0">
        <div class="flex items-center gap-3">
            <a href="{{ route('rooms.landing') }}" class="text-lg font-black text-green-400 no-underline">Laraoke</a>
            <span class="text-white/10 text-sm">/</span>
            <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/[0.06]">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="font-mono text-sm tracking-widest text-white/50">{{ $room->code }}</span>
            </div>
        </div>
        <div class="flex items-center gap-2 host-header-info">
            <button type="button" id="btn-copy-link"
                    class="press-effect px-3 py-1.5 glass rounded-lg text-xs text-white/50 hover:text-white transition-all duration-200 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                Copy Link
            </button>
            <button type="button" id="btn-show-qr"
                    class="press-effect px-3 py-1.5 glass rounded-lg text-xs text-white/50 hover:text-white transition-all duration-200 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                QR Code
            </button>
            <form method="POST" action="{{ route('rooms.close', $room->code) }}" class="inline">
                @csrf
                <button type="submit"
                        class="press-effect px-3 py-1.5 glass rounded-lg text-xs text-red-400/60 hover:text-red-400 transition-all duration-200 cursor-pointer border-none">
                    Close Room
                </button>
            </form>
        </div>
    </header>

    {{-- Marquee --}}
    <div class="relative overflow-hidden py-2 border-b border-white/[0.04] bg-black/40 backdrop-blur-sm">
        <span class="block marquee-scroll text-sm font-semibold text-transparent bg-clip-text bg-gradient-to-r from-green-400 via-emerald-300 to-green-400 bg-[length:200%_100%] animate-gradient-shift whitespace-nowrap">
            🎤 Sing your heart out! Add songs to the queue and take the stage when it's your turn. 🎶
        </span>
    </div>

    {{-- Main layout --}}
    <div class="host-main-layout flex-1 flex gap-5 px-5 pb-5 overflow-hidden" style="min-height:0">

        {{-- LEFT: Video Player --}}
        <div class="host-video-container flex-1 flex flex-col relative rounded-[var(--radius-glass)] overflow-hidden
                    transition-all duration-500" style="min-height:0" id="video-wrapper">
            {{-- Pulse glow border (active only when playing) --}}
            <div id="video-glow" class="absolute inset-0 rounded-[var(--radius-glass)] pointer-events-none opacity-0 transition-opacity duration-500" style="box-shadow:inset 0 0 0 1px rgba(34,197,94,0.15)"></div>

            {{-- Empty state --}}
            <div id="player-empty" class="absolute inset-0 flex flex-col items-center justify-center z-10 glass-strong rounded-[var(--radius-glass)]" style="background:rgba(8,8,8,0.8)">
                <div class="w-20 h-20 rounded-full bg-green-500/5 flex items-center justify-center mb-5 ring-1 ring-white/[0.04] animate-float">
                    <svg class="w-10 h-10 text-green-500/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-2xl font-black text-white/70">Waiting for songs...</h2>
                <p class="mt-2 text-sm text-white/30">Search and add songs to get the party started!</p>
            </div>

            {{-- Active player --}}
            <div id="player-active" class="hidden flex-1 flex flex-col relative" style="min-height:0">
                <div id="youtube-player" class="flex-1 bg-black" style="min-height:0"></div>
                <div class="flex items-center justify-between px-5 py-3" style="background:linear-gradient(to top,rgba(0,0,0,0.9) 0%,rgba(0,0,0,0.4) 100%)">
                    <div class="min-w-0 flex-1">
                        <h3 id="player-title" class="text-base font-bold text-white truncate drop-shadow-lg"></h3>
                        <p id="player-artist" class="text-xs text-white/60 drop-shadow-lg"></p>
                        <p id="player-added-by" class="text-[10px] text-white/30 drop-shadow-lg"></p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0 ml-4">
                        <div id="playing-indicator" class="flex items-center gap-2 text-[10px] text-green-400 opacity-0 transition-all duration-500 font-bold uppercase tracking-wider">
                            <div class="flex items-center gap-[2px] h-4">
                                <span class="w-[2px] bg-green-400 rounded-full animate-eq-1" style="height:8px"></span>
                                <span class="w-[2px] bg-green-400 rounded-full animate-eq-2" style="height:8px"></span>
                                <span class="w-[2px] bg-green-400 rounded-full animate-eq-3" style="height:8px"></span>
                            </div>
                            Playing
                        </div>
                        @include('partials.player-controls', ['room' => $room])
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Sidebar --}}
        <div class="host-sidebar shrink-0 flex flex-col overflow-hidden rounded-[var(--radius-glass)] glass" style="width:340px">

            {{-- Currently Singing --}}
            <div id="now-singing" class="hidden px-5 py-5 flex flex-col items-center text-center gap-3"
                 style="background:linear-gradient(180deg,rgba(34,197,94,0.08) 0%,transparent 100%);border-bottom:1px solid rgba(34,197,94,0.15)">
                <div class="w-14 h-14 rounded-full bg-green-500 flex items-center justify-center animate-pulse-glow">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <div>
                    <div class="text-[10px] text-green-400/70 uppercase tracking-[0.15em] font-bold">Currently Singing</div>
                    <div id="current-singer" class="text-lg font-bold text-white mt-1">—</div>
                </div>
                <form action="{{ route('rooms.queue.next', $room->code) }}" method="POST" class="js-ajax w-full" novalidate>
                    @csrf
                    <button type="submit" class="press-effect w-full py-2.5 rounded-xl glass text-xs font-bold text-white/70 hover:text-white transition-all">
                        <svg class="w-4 h-4 inline mr-1.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
                        Skip Song
                    </button>
                </form>
            </div>

            <div id="now-singing-empty" class="px-5 py-5 flex flex-col items-center text-center gap-3 border-b border-white/[0.04]">
                <div class="w-14 h-14 rounded-full bg-white/[0.03] flex items-center justify-center">
                    <svg class="w-7 h-7 text-white/[0.08] animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 1.105 3 2zM9 10l12-3"/></svg>
                </div>
                <div class="text-[10px] text-white/20 uppercase tracking-[0.15em]">Waiting for singers...</div>
            </div>

            {{-- Pill Tabs --}}
            <div class="flex gap-1 px-3 py-3 border-b border-white/[0.04]">
                <button class="sidebar-tab flex-1 py-2 text-xs font-bold rounded-full bg-green-500/15 text-green-400 transition-all duration-300 cursor-pointer border-none" data-tab="queue">Up Next</button>
                <button class="sidebar-tab flex-1 py-2 text-xs font-bold rounded-full bg-transparent text-white/30 hover:text-white/50 transition-all duration-300 cursor-pointer border-none" data-tab="scores">Scores</button>
                <button class="sidebar-tab flex-1 py-2 text-xs font-bold rounded-full bg-transparent text-white/30 hover:text-white/50 transition-all duration-300 cursor-pointer border-none" data-tab="search">Search</button>
            </div>

            {{-- Tab content --}}
            <div class="flex-1 overflow-y-auto hide-scrollbar p-4">

                {{-- Queue tab --}}
                <div id="tab-queue" class="tab-content flex flex-col gap-3">
                    <div id="next-song-card" class="hidden text-center glass rounded-[var(--radius-glass)] p-4 border border-white/[0.04] animate-fade-slide-down">
                        <div class="text-[10px] text-green-400/70 uppercase tracking-[0.15em] font-bold mb-2">Next Song</div>
                        <h3 id="next-song-title" class="text-sm font-bold text-white mb-1 line-clamp-2"></h3>
                        <div id="next-song-added" class="text-xs text-white/40"></div>
                    </div>
                    <div id="on-deck" class="flex flex-col gap-1.5"></div>
                    <div id="queue-count-more" class="hidden text-center text-xs text-white/20 mt-1"></div>
                    <div id="queue-empty-tab" class="flex-1 flex flex-col items-center justify-center text-center text-white/20 py-10">
                        <svg class="w-10 h-10 text-white/[0.06] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 1.105 3 2zM9 10l12-3"/></svg>
                        <p class="text-sm">The queue is empty.</p>
                        <p class="text-xs mt-1 text-white/20">Go to the Search tab to add songs!</p>
                    </div>
                </div>

                {{-- Scores tab --}}
                <div id="tab-scores" class="tab-content hidden flex flex-col gap-2">
                    <div id="leaderboard-loading" class="flex flex-col gap-2 py-4">
                        <div class="skeleton h-14 w-full"></div>
                        <div class="skeleton h-14 w-full"></div>
                        <div class="skeleton h-14 w-3/4"></div>
                    </div>
                    <div id="leaderboard-list" class="flex flex-col gap-2"></div>
                    <div id="leaderboard-empty" class="hidden flex-1 flex flex-col items-center justify-center text-center text-white/20 py-10">
                        <svg class="w-10 h-10 text-white/[0.06] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <p class="text-sm">No scores yet.</p>
                        <p class="text-xs mt-1 text-white/20">Start singing to get on the board!</p>
                    </div>
                </div>

                {{-- Search tab --}}
                <div id="tab-search" class="tab-content hidden">
                    @include('partials.youtube-search', ['room' => $room])
                </div>
            </div>

            {{-- Footer --}}
            <div class="shrink-0 px-4 py-3 flex items-center gap-2 border-t border-white/[0.04] bg-black/30">
                <div class="w-1.5 h-1.5 rounded-full bg-green-400/60 shrink-0"></div>
                <span class="font-mono text-xs font-bold tracking-[0.25em] text-green-400/80">{{ $room->code }}</span>
                <span class="text-[9px] text-white/20 ml-auto">Share code to invite</span>
            </div>
        </div>
    </div>
</div>

@else
{{-- =========== GUEST VIEW =========== --}}
<div class="flex flex-col" style="height:100vh;background:var(--color-surface)">

    {{-- Header --}}
    <header class="glass flex items-center justify-between px-4 py-3 shrink-0 rounded-none border-b border-white/[0.04] border-t-0 border-l-0 border-r-0">
        <div class="flex items-center gap-2 flex-wrap">
            <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/[0.06]">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="font-bold text-sm text-white/70">Room <span class="text-green-400">{{ $room->code }}</span></span>
            </div>
            @if(session('room_nickname'))
            <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-500/10 border border-green-500/20">
                <svg class="w-3 h-3 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span class="text-xs font-semibold text-green-400 truncate max-w-[120px]">{{ session('room_nickname') }}</span>
            </div>
            @endif
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" onclick="openQRModal()"
                    class="press-effect px-2.5 py-1.5 glass rounded-lg text-xs text-white/50 hover:text-white transition-all duration-200 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
                <span class="hidden sm:inline">QR</span>
            </button>
            <a href="{{ route('rooms.landing') }}"
               class="press-effect px-3 py-1.5 glass rounded-lg text-xs text-white/50 hover:text-white transition-all duration-200 no-underline shrink-0">
                Leave
            </a>
        </div>
    </header>

    {{-- Main content --}}
    <div class="flex-1 flex flex-col overflow-hidden" style="min-height:0">

        {{-- Search bar --}}
        <div class="px-4 pt-3 pb-2">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-white/20 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="guest-search-input" placeholder="Search Songs or Artist" maxlength="100"
                           class="w-full bg-white/5 border border-white/10 rounded-full pl-10 pr-9 py-2.5 text-sm text-white placeholder-white/20
                                  focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500/30 transition-all duration-300">
                    <button type="button" id="guest-search-clear" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-white/30 hover:text-white/60 bg-transparent border-none cursor-pointer p-1 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <button type="button" id="guest-search-go"
                        class="press-effect px-4 py-2 glass rounded-full text-xs text-white/50 hover:text-white transition-all">
                    Go
                </button>
            </div>
        </div>

        {{-- Now Playing card --}}
        <div id="guest-now-playing" class="hidden mx-4 mb-3 px-4 py-3 flex items-center gap-3 rounded-[var(--radius-glass)]
                    animate-fade-slide-down overflow-hidden relative"
             style="background:linear-gradient(135deg,#15803d,#166534);">
            <div class="absolute inset-0 opacity-30 animate-gradient-shift" style="background:linear-gradient(135deg,#22c55e,#059669,#10b981,#22c55e);background-size:300% 300%"></div>
            <div class="relative w-14 h-14 shrink-0">
                <img id="guest-now-thumb" src="" alt="" class="w-full h-full object-cover rounded-full ring-2 ring-white/20">
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white drop-shadow-lg" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                </div>
            </div>
            <div class="relative flex-1 min-w-0">
                <div class="text-[10px] text-white/70 uppercase tracking-[0.1em] font-semibold">Now Playing</div>
                <div id="guest-now-title" class="text-sm font-bold text-white truncate"></div>
                <div id="guest-now-added" class="text-xs text-white/60 truncate"></div>
            </div>
            <button type="button" id="guest-skip-btn"
                    class="relative shrink-0 px-3 py-1.5 rounded-full text-xs font-bold text-white cursor-pointer press-effect flex items-center gap-1.5" style="background:rgba(0,0,0,0.25);border:none">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
                Skip
            </button>
        </div>

        {{-- Pill Tab bar --}}
        <div class="flex gap-1 px-4 mb-3 overflow-x-auto hide-scrollbar">
            <button class="guest-tab flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-full bg-green-500/15 text-green-400 transition-all duration-300 cursor-pointer border-none whitespace-nowrap" data-tab="popular">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/></svg>
                Popular
            </button>
            <button class="guest-tab px-4 py-2 text-xs font-bold rounded-full bg-transparent text-white/30 hover:text-white/50 transition-all duration-300 cursor-pointer border-none whitespace-nowrap" data-tab="queue">Queue</button>
            <button class="guest-tab flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-full bg-transparent text-white/30 hover:text-white/50 transition-all duration-300 cursor-pointer border-none whitespace-nowrap" data-tab="scores">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Scores
            </button>
            <button class="guest-tab px-4 py-2 text-xs font-bold rounded-full bg-transparent text-white/30 hover:text-white/50 transition-all duration-300 cursor-pointer border-none whitespace-nowrap" data-tab="mysong">My Song</button>
        </div>

        {{-- Tab content --}}
        <div class="flex-1 overflow-y-auto px-4 pb-4 hide-scrollbar" style="min-height:0">

            {{-- Popular tab --}}
            <div id="guest-tab-popular" class="guest-tab-content flex flex-col gap-3 animate-fade-slide-up">
                <div id="popular-loading" class="flex flex-col gap-2 py-4">
                    <div class="skeleton h-16 w-full rounded-xl"></div>
                    <div class="skeleton h-16 w-full rounded-xl"></div>
                    <div class="skeleton h-16 w-3/4 rounded-xl"></div>
                </div>
                <div id="popular-list" class="flex flex-col gap-2"></div>
            </div>

            {{-- Queue tab --}}
            <div id="guest-tab-queue" class="guest-tab-content hidden flex flex-col gap-2"></div>

            {{-- Scores tab --}}
            <div id="guest-tab-scores" class="guest-tab-content hidden flex flex-col gap-2">
                <div id="guest-leaderboard-loading" class="flex flex-col gap-2 py-4">
                    <div class="skeleton h-14 w-full rounded-xl"></div>
                    <div class="skeleton h-14 w-full rounded-xl"></div>
                    <div class="skeleton h-14 w-3/4 rounded-xl"></div>
                </div>
                <div id="guest-leaderboard-list" class="flex flex-col gap-2"></div>
                <div id="guest-leaderboard-empty" class="hidden flex flex-col items-center justify-center text-center text-white/20 py-10">
                    <svg class="w-10 h-10 text-white/[0.06] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <p class="text-sm">No scores yet.</p>
                    <p class="text-xs mt-1 text-white/20">Start singing to get on the board!</p>
                </div>
            </div>

            {{-- My Song tab --}}
            <div id="guest-tab-mysong" class="guest-tab-content hidden flex flex-col gap-2">
                <div id="mysong-empty" class="flex flex-col items-center justify-center text-center text-white/20 py-10">
                    <div class="w-16 h-16 rounded-full bg-green-500/5 flex items-center justify-center mb-4 ring-1 ring-white/[0.04]">
                        <svg class="w-8 h-8 text-green-500/20 animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 1.105 3 2zM9 10l12-3"/></svg>
                    </div>
                    <p class="text-sm text-white/40 font-semibold">Your stage awaits!</p>
                    <p class="text-xs mt-1 text-white/20">Search for songs above and add them to the queue.</p>
                </div>
                <div id="mysong-list" class="flex flex-col gap-2"></div>
            </div>

            {{-- Search results --}}
            <div id="guest-search-results" class="hidden flex flex-col gap-3"></div>
        </div>
    </div>
</div>
@endif

{{-- QR Panel (slides in from right, shared both views) --}}
<div id="qrModalOverlay" class="fixed inset-0 z-50 opacity-0 pointer-events-none transition-all duration-400">
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm cursor-pointer" onclick="closeQRModal()"></div>
    <div id="qrModalContent" class="absolute right-0 top-0 h-full w-[340px] max-w-[85vw] glass-elevated rounded-none translate-x-full transition-transform duration-400 cursor-default flex flex-col" onclick="event.stopPropagation()">
        <div class="flex-1 flex flex-col items-center justify-center px-7 py-10">
            <button type="button" onclick="closeQRModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-white/30 hover:text-white hover:bg-white/10 transition-all duration-200 cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>

            <div class="w-12 h-12 rounded-2xl bg-green-500/10 flex items-center justify-center mb-5 ring-1 ring-white/[0.04]">
                <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
            </div>

            <p class="text-xs font-medium text-white/40 uppercase tracking-[0.15em] mb-1">Scan to Join</p>
            <p class="font-bitcount text-xl tracking-[0.15em] text-green-400 mb-7">{{ $room->code }}</p>

            <div class="relative inline-flex mb-6">
                <div class="absolute inset-0 -m-3 rounded-2xl bg-green-500/20 blur-2xl animate-breathe pointer-events-none"></div>
                <div id="qrcode" class="relative bg-white rounded-xl p-2 shadow-xl shadow-black/40 flex justify-center"></div>
            </div>

            <p class="text-[10px] text-white/20 text-center">Point your camera at the QR code</p>
        </div>

        <div class="shrink-0 px-7 py-4 border-t border-white/[0.04] flex items-center gap-2">
            <span class="text-[10px] text-white/20">Room:</span>
            <span class="font-mono text-xs font-bold tracking-[0.25em] text-green-400/80">{{ $room->code }}</span>
        </div>
    </div>
</div>

{{-- Celebration modal --}}
@include('partials.score-modal')

{{-- Toast notification --}}
<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[60] px-5 py-3 rounded-xl text-xs font-semibold shadow-2xl transition-all duration-400 opacity-0 pointer-events-none translate-y-4 flex items-center gap-2.5"></div>

<script>
    window.KARAOKE = {
        currentQueueId: null,
        player: null,
        isPlaying: false,
        currentSongId: null,
        roomCode: '{{ $room->code }}',
        isHost: {{ $isHost ? 'true' : 'false' }},
        guestName: '{{ session('room_nickname', '') }}',
    };
</script>
</body>
</html>
