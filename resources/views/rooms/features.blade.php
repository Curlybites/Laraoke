<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Features - Laraoke</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bitcount+Grid+Double:wght@100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .nav-link { position: relative; text-decoration: none; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -2px; left: 50%;
            width: 0; height: 2px; background: #22c55e;
            transition: width 0.3s ease, left 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; left: 0; }
        .nav-link.active { color: #22c55e; }
        .nav-link.active::after { width: 100%; left: 0; }
        .feature-card {
            opacity: 0;
            animation: cardUp 0.5s ease-out forwards;
        }
        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }
        .feature-card:nth-child(5) { animation-delay: 0.5s; }
        .feature-card:nth-child(6) { animation-delay: 0.6s; }
        @keyframes cardUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden selection:bg-green-500/20 selection:text-green-300">
    <div class="fixed inset-0 z-0 pointer-events-none"
         style="background:
            radial-gradient(ellipse 70% 50% at 20% 40%, rgba(34,197,94,0.06) 0%, transparent 60%),
            radial-gradient(ellipse 50% 40% at 80% 60%, rgba(16,185,129,0.04) 0%, transparent 50%),
            radial-gradient(ellipse 40% 30% at 50% 80%, rgba(5,150,105,0.02) 0%, transparent 50%);
            background-color: #050505;"></div>

    <div class="relative z-10 flex flex-col min-h-screen">
        <header class="flex justify-between items-center py-5 px-6 md:px-10 max-w-[1400px] mx-auto w-full">
            <a href="{{ route('rooms.landing') }}" class="text-lg md:text-xl tracking-[0.15em] uppercase text-white/80 select-none font-bold no-underline">
                <span class="text-green-400">Lara</span>oke
            </a>
            <nav class="flex items-center gap-6 md:gap-8 text-xs md:text-sm font-semibold uppercase tracking-widest text-white/40">
                <a href="{{ route('features') }}" class="nav-link active">Features</a>
                <a href="{{ route('faq') }}" class="nav-link">FAQ</a>
                <a href="{{ route('support') }}" class="nav-link">Contact</a>
            </nav>
        </header>

        <main class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-3xl">
                <h1 class="font-bitcount text-4xl md:text-5xl text-center mb-12">
                    <span class="bg-gradient-to-r from-green-400 via-emerald-400 to-green-300 bg-clip-text text-transparent">Features</span>
                </h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
                    <div class="feature-card glass rounded-2xl p-6 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] mb-4">
                                <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="9" y="2" width="6" height="11" rx="3"/><path d="M5 10a7 7 0 0 0 14 0"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="8" y1="22" x2="16" y2="22"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-white mb-1">Instant Rooms</h3>
                            <p class="text-xs text-white/40 leading-relaxed">Create a room in seconds. No account, no email, no password needed.</p>
                        </div>
                    </div>

                    <div class="feature-card glass rounded-2xl p-6 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] mb-4">
                                <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-white mb-1">Real-time Sync</h3>
                            <p class="text-xs text-white/40 leading-relaxed">Queue updates, song changes, and scores sync instantly via WebSockets.</p>
                        </div>
                    </div>

                    <div class="feature-card glass rounded-2xl p-6 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] mb-4">
                                <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-white mb-1">YouTube Playback</h3>
                            <p class="text-xs text-white/40 leading-relaxed">Search and play any YouTube song directly in your room. Built-in player controls.</p>
                        </div>
                    </div>

                    <div class="feature-card glass rounded-2xl p-6 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] mb-4">
                                <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-white mb-1">Scoring & Leaderboard</h3>
                            <p class="text-xs text-white/40 leading-relaxed">Get scored after each song. Compete with friends on the live leaderboard.</p>
                        </div>
                    </div>

                    <div class="feature-card glass rounded-2xl p-6 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] mb-4">
                                <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-white mb-1">QR Sharing</h3>
                            <p class="text-xs text-white/40 leading-relaxed">Share the QR code or room code. Others join instantly — no app download needed.</p>
                        </div>
                    </div>

                    <div class="feature-card glass rounded-2xl p-6 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] mb-4">
                                <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-white mb-1">Privacy First</h3>
                            <p class="text-xs text-white/40 leading-relaxed">No registration, no data collection. Just a nickname and the songs you add.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="flex justify-between items-center py-6 px-6 md:px-10 max-w-[1400px] mx-auto w-full mt-auto">
            <p class="text-xs md:text-sm text-white/20">&copy; {{ date('Y') }} Laraoke.</p>
            <div class="flex gap-6 text-xs md:text-sm text-white/30">
                <a href="#" class="nav-link text-white/30 hover:text-green-400 transition-colors">Privacy</a>
                <a href="#" class="nav-link text-white/30 hover:text-green-400 transition-colors">Terms</a>
                <a href="{{ route('support') }}" class="nav-link text-white/30 hover:text-green-400 transition-colors">Support</a>
            </div>
        </footer>
    </div>
</body>
</html>
