<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laraoke - Virtual Karaoke Party</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bitcount+Grid+Double:wght@100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .nav-link {
            position: relative;
            text-decoration: none;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #22c55e;
            transition: width 0.3s ease, left 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
            left: 0;
        }

        .floating-label-group {
            position: relative;
        }
        .floating-label-group input:focus + label,
        .floating-label-group input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 0.65rem;
            color: #22c55e;
            opacity: 1;
        }
        .floating-label-group input::placeholder {
            color: transparent;
        }

        .brand-fade {
            opacity: 0;
            animation: brandFade 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
        }
        @keyframes brandFade {
            0% { opacity: 0; transform: translateY(20px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        .tagline-fade {
            opacity: 0;
            animation: taglineFade 0.8s ease-out 0.6s forwards;
        }
        @keyframes taglineFade {
            to { opacity: 1; transform: translateY(0); }
        }

        .card-up {
            opacity: 0;
            transform: translateY(24px);
        }
        .card-up:nth-child(1) { animation: cardUp 0.5s ease-out 0.4s forwards; }
        .card-up:nth-child(2) { animation: cardUp 0.5s ease-out 0.6s forwards; }
        @keyframes cardUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .laraoke-display {
            font-size: clamp(3.5rem, 12vw, 10rem);
            line-height: 1;
            letter-spacing: -0.03em;
        }
        .laraoke-display-md {
            font-size: clamp(2.2rem, 6vw, 3.5rem);
        }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden selection:bg-green-500/20 selection:text-green-300">

    {{-- Ambient mesh background --}}
    <div class="fixed inset-0 z-0 pointer-events-none"
         style="background:
            radial-gradient(ellipse 70% 50% at 20% 40%, rgba(34,197,94,0.06) 0%, transparent 60%),
            radial-gradient(ellipse 50% 40% at 80% 60%, rgba(16,185,129,0.04) 0%, transparent 50%),
            radial-gradient(ellipse 40% 30% at 50% 80%, rgba(5,150,105,0.02) 0%, transparent 50%);
            background-color: #050505;"></div>

    <div class="relative z-10 flex flex-col min-h-screen">

        {{-- Header --}}
        <header class="flex justify-between items-center py-5 px-6 md:px-10 max-w-[1400px] mx-auto w-full">
            <span class="text-lg md:text-xl  tracking-[0.15em] uppercase text-white/80 select-none font-bold">
                <span class="text-green-400 ">Lara</span>oke
            </span>
            <nav class="flex items-center gap-6 md:gap-8 text-xs md:text-sm font-semibold uppercase tracking-widest text-white/40">
                <a href="{{ route('features') }}" class="nav-link">Features</a>
                <a href="{{ route('faq') }}" class="nav-link">FAQ</a>
                <a href="{{ route('support') }}" class="nav-link">Contact</a>
            </nav>
        </header>

        {{-- Flash messages --}}
        <div id="flash-zone">
        @if (session('success'))
            <div class="max-w-[1400px] mx-auto w-full px-6 mb-2">
                <div class="px-4 py-3 bg-green-500/10 border border-green-500/20 rounded-xl text-green-400 text-sm text-center animate-fade-slide-down">{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-[1400px] mx-auto w-full px-6 mb-2">
                <div class="px-4 py-3 bg-red-500/10 border border-red-500/20 rounded-xl text-red-400 text-sm text-center animate-fade-slide-down">{{ session('error') }}</div>
            </div>
        @endif
        </div>

        {{-- Main content --}}
        <main class="flex flex-col md:flex-row flex-1">

            {{-- LEFT: Brand Zone --}}
            <section class="w-full md:w-1/2 flex flex-col items-center justify-center relative py-14 md:py-0 px-6 overflow-hidden">
                {{-- Breathing glow --}}
                <div class="absolute top-1/2 left-1/2 w-[40vw] max-w-[500px] aspect-square rounded-full
                            bg-green-500/15 blur-[120px] animate-breathe pointer-events-none"
                     style="transform: translate(-50%, -50%);"></div>

                <div class="flex flex-col items-center relative z-10 brand-fade">
                    <h1 class="font-bitcount laraoke-display select-none text-center">
                        <span class="bg-gradient-to-r from-green-400 via-emerald-400 to-green-300 bg-clip-text text-transparent">LARA</span><span class="text-white" style="text-shadow:0 0 60px rgba(34,197,94,0.2);">OKE</span>
                    </h1>
                    <p class="tagline-fade text-white/40 text-base md:text-lg mt-6 max-w-xs text-center font-light">
                        Your virtual stage awaits.
                    </p>
                    <p class="text-white/25 text-sm mt-3 max-w-[260px] text-center font-light leading-relaxed">
                        Create a room, queue songs, and sing live with friends — no account needed.
                    </p>
                </div>
            </section>

            {{-- RIGHT: Action Zone --}}
            <section class="w-full md:w-1/2 flex items-center justify-center p-4 md:p-8 lg:p-12 pb-24 md:pb-8 md:border-l border-white/[0.04]">
                <div class="w-full max-w-md flex flex-col gap-4 md:gap-5">

                    {{-- HOST CARD --}}
                    <div class="card-up glass rounded-2xl p-5 md:p-7 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] group-hover:ring-green-500/20 transition-all duration-300">
                                    <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="9" y="2" width="6" height="11" rx="3"/>
                                        <path d="M5 10a7 7 0 0 0 14 0"/>
                                        <line x1="12" y1="19" x2="12" y2="22"/>
                                        <line x1="8" y1="22" x2="16" y2="22"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-white/40 uppercase tracking-[0.15em]">Host</p>
                                    <h2 class="text-base md:text-lg font-bold text-white">Create a Room</h2>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('rooms.store') }}">
                                @csrf
                                <div class="floating-label-group mb-3">
                                    <input type="text" id="host-name" name="nickname" placeholder="Your name" required maxlength="50"
                                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-4 pb-2 text-sm text-white
                                                  focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500/50
                                                  transition-all duration-300">
                                    <label for="host-name"
                                           class="absolute left-4 top-3.5 text-xs text-white/30 transition-all duration-300 pointer-events-none">
                                        YOUR NAME
                                    </label>
                                </div>
                                <input type="hidden" name="name" value="">
                                <button type="submit"
                                        class="press-effect w-full py-3 rounded-xl bg-green-500 hover:bg-green-400 active:bg-green-600
                                               text-black font-bold uppercase tracking-wider text-sm transition-all duration-200
                                               shadow-lg shadow-green-500/20 hover:shadow-green-500/40 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Create Room
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- JOIN CARD --}}
                    <div class="card-up glass rounded-2xl p-5 md:p-7 transition-all duration-300 hover:border-green-500/20 group relative overflow-hidden">
                        <div class="absolute inset-0 bg-green-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none"></div>
                        <div class="relative">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06] group-hover:ring-green-500/20 transition-all duration-300">
                                    <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-white/40 uppercase tracking-[0.15em]">Join</p>
                                    <h2 class="text-base md:text-lg font-bold text-white">Enter a Room</h2>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('rooms.join') }}">
                                @csrf
                                <div class="floating-label-group mb-3">
                                    <input type="text" id="join-name" name="nickname" placeholder="Your name" required maxlength="50"
                                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-4 pb-2 text-sm text-white
                                                  focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500/50
                                                  transition-all duration-300">
                                    <label for="join-name"
                                           class="absolute left-4 top-3.5 text-xs text-white/30 transition-all duration-300 pointer-events-none">
                                        YOUR NAME
                                    </label>
                                </div>
                                <div class="flex gap-2.5">
                                    <div class="floating-label-group flex-1">
                                        <input type="text" id="room-code" name="code" placeholder="Room code" required maxlength="6"
                                               style="text-transform:uppercase;letter-spacing:0.2em"
                                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-4 pb-2 text-sm font-bold text-white text-center
                                                      focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500/50
                                                      transition-all duration-300">
                                        <label for="room-code"
                                               class="absolute left-1/2 -translate-x-1/2 top-3.5 text-xs text-white/30 transition-all duration-300 pointer-events-none">
                                            ROOM CODE
                                        </label>
                                    </div>
                                    <button type="submit"
                                            class="press-effect shrink-0 px-5 rounded-xl bg-green-500 hover:bg-green-400 active:bg-green-600
                                                   text-black transition-all duration-200 flex items-center justify-center
                                                   shadow-lg shadow-green-500/20 hover:shadow-green-500/40">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </section>

        </main>

        {{-- Footer --}}
        <footer class="flex justify-between items-center py-6 px-6 md:px-10 max-w-[1400px] mx-auto w-full mt-auto">
            <p class="text-xs md:text-sm text-white/20">&copy; {{ date('Y') }} Laraoke.</p>
            <div class="flex gap-6 text-xs md:text-sm text-white/30">
                <a href="#" class="nav-link text-white/30 hover:text-green-400 transition-colors">Privacy</a>
                <a href="#" class="nav-link text-white/30 hover:text-green-400 transition-colors">Terms</a>
                <a href="{{ route('support') }}" class="nav-link text-white/30 hover:text-green-400 transition-colors">Support</a>
            </div>
        </footer>
    </div>

{{-- Auto-dismiss flash messages + closed-room notice --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (localStorage.getItem('room_closed') === '1') {
        localStorage.removeItem('room_closed');
        var el = document.createElement('div');
        el.className = 'max-w-[1400px] mx-auto w-full px-6 mb-2';
        el.innerHTML = '<div class="px-4 py-3 bg-yellow-500/10 border border-yellow-500/20 rounded-xl text-yellow-400 text-sm text-center animate-fade-slide-down">The room has been closed by the host.</div>';
        document.getElementById('flash-zone').prepend(el);
    }

    document.querySelectorAll('[class*="animate-fade-slide-down"]').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-10px)';
            setTimeout(function () { el.remove(); }, 300);
        }, 2000);
    });
});
</script>
</body>
</html>
