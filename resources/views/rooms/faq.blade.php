<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FAQ - Laraoke</title>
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

        .faq-item {
            opacity: 0;
            animation: fadeUp 0.5s ease-out forwards;
        }
        .faq-item:nth-child(1) { animation-delay: 0.05s; }
        .faq-item:nth-child(2) { animation-delay: 0.1s; }
        .faq-item:nth-child(3) { animation-delay: 0.15s; }
        .faq-item:nth-child(4) { animation-delay: 0.2s; }
        .faq-item:nth-child(5) { animation-delay: 0.25s; }
        .faq-item:nth-child(6) { animation-delay: 0.3s; }
        .faq-item:nth-child(7) { animation-delay: 0.35s; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
            opacity: 0;
        }
        .faq-answer.open {
            max-height: 200px;
            opacity: 1;
        }
        .faq-chevron {
            transition: transform 0.3s ease;
        }
        .faq-chevron.open {
            transform: rotate(180deg);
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
                <a href="{{ route('features') }}" class="nav-link">Features</a>
                <a href="{{ route('faq') }}" class="nav-link active">FAQ</a>
                <a href="{{ route('support') }}" class="nav-link">Contact</a>
            </nav>
        </header>

        <main class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-2xl">
                <h1 class="font-bitcount text-4xl md:text-5xl text-center mb-12">
                    <span class="bg-gradient-to-r from-green-400 via-emerald-400 to-green-300 bg-clip-text text-transparent">FAQ</span>
                </h1>

                <div class="flex flex-col gap-3">
                    <div class="faq-item glass rounded-2xl overflow-hidden transition-all duration-300">
                        <button class="faq-toggle w-full flex items-center justify-between px-5 py-4 text-left bg-transparent border-none cursor-pointer" type="button">
                            <span class="text-sm font-bold text-white">How do I create a room?</span>
                            <svg class="faq-chevron w-4 h-4 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="faq-answer px-5 pb-4">
                            <p class="text-xs text-white/50 leading-relaxed">Click "Create a Room" on the landing page, enter your nickname, and tap the green button. Your room is ready instantly — share the 6-letter code or QR with friends.</p>
                        </div>
                    </div>

                    <div class="faq-item glass rounded-2xl overflow-hidden transition-all duration-300">
                        <button class="faq-toggle w-full flex items-center justify-between px-5 py-4 text-left bg-transparent border-none cursor-pointer" type="button">
                            <span class="text-sm font-bold text-white">How do others join my room?</span>
                            <svg class="faq-chevron w-4 h-4 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="faq-answer px-5 pb-4">
                            <p class="text-xs text-white/50 leading-relaxed">Share the 6-letter room code or scan the QR code. Friends enter the code on the landing page, pick a nickname, and they're in — no account needed.</p>
                        </div>
                    </div>

                    <div class="faq-item glass rounded-2xl overflow-hidden transition-all duration-300">
                        <button class="faq-toggle w-full flex items-center justify-between px-5 py-4 text-left bg-transparent border-none cursor-pointer" type="button">
                            <span class="text-sm font-bold text-white">How do I add songs to the queue?</span>
                            <svg class="faq-chevron w-4 h-4 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="faq-answer px-5 pb-4">
                            <p class="text-xs text-white/50 leading-relaxed">Go to the Search tab, type a song or artist name, and tap "+ Queue" on any result. Your song joins the queue and plays when it's your turn.</p>
                        </div>
                    </div>

                    <div class="faq-item glass rounded-2xl overflow-hidden transition-all duration-300">
                        <button class="faq-toggle w-full flex items-center justify-between px-5 py-4 text-left bg-transparent border-none cursor-pointer" type="button">
                            <span class="text-sm font-bold text-white">Can I skip a song?</span>
                            <svg class="faq-chevron w-4 h-4 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="faq-answer px-5 pb-4">
                            <p class="text-xs text-white/50 leading-relaxed">Yes! Any participant can skip the current song using the Skip button. There's no host-only restriction.</p>
                        </div>
                    </div>

                    <div class="faq-item glass rounded-2xl overflow-hidden transition-all duration-300">
                        <button class="faq-toggle w-full flex items-center justify-between px-5 py-4 text-left bg-transparent border-none cursor-pointer" type="button">
                            <span class="text-sm font-bold text-white">How does scoring work?</span>
                            <svg class="faq-chevron w-4 h-4 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="faq-answer px-5 pb-4">
                            <p class="text-xs text-white/50 leading-relaxed">After each song ends, a celebration screen shows your score. Scores are saved automatically and appear on the leaderboard — highest score wins bragging rights.</p>
                        </div>
                    </div>

                    <div class="faq-item glass rounded-2xl overflow-hidden transition-all duration-300">
                        <button class="faq-toggle w-full flex items-center justify-between px-5 py-4 text-left bg-transparent border-none cursor-pointer" type="button">
                            <span class="text-sm font-bold text-white">Do I need an account?</span>
                            <svg class="faq-chevron w-4 h-4 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="faq-answer px-5 pb-4">
                            <p class="text-xs text-white/50 leading-relaxed">No. Everything is anonymous — just pick a nickname when you create or join a room. No email, no password, no data stored.</p>
                        </div>
                    </div>

                    <div class="faq-item glass rounded-2xl overflow-hidden transition-all duration-300">
                        <button class="faq-toggle w-full flex items-center justify-between px-5 py-4 text-left bg-transparent border-none cursor-pointer" type="button">
                            <span class="text-sm font-bold text-white">What happens when the host leaves?</span>
                            <svg class="faq-chevron w-4 h-4 text-green-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="faq-answer px-5 pb-4">
                            <p class="text-xs text-white/50 leading-relaxed">When the host closes the room, it's deleted and everyone is redirected to the landing page. Rooms are temporary by design.</p>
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

    <script>
        document.querySelectorAll('.faq-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var answer = this.nextElementSibling;
                var chevron = this.querySelector('.faq-chevron');
                answer.classList.toggle('open');
                chevron.classList.toggle('open');
            });
        });
    </script>
</body>
</html>
