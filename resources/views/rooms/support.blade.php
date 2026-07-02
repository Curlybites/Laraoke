<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support - Laraoke</title>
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

        .floating-label-group {
            position: relative;
        }
        .floating-label-group textarea:focus + label,
        .floating-label-group textarea:not(:placeholder-shown) + label,
        .floating-label-group input:focus + label,
        .floating-label-group input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 0.65rem;
            color: #22c55e;
            opacity: 1;
        }
        .floating-label-group textarea::placeholder,
        .floating-label-group input::placeholder {
            color: transparent;
        }

        .support-card {
            opacity: 0;
            animation: cardUp 0.5s ease-out 0.2s forwards;
        }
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
                <a href="{{ route('features') }}" class="nav-link">Features</a>
                <a href="{{ route('faq') }}" class="nav-link">FAQ</a>
                <a href="{{ route('support') }}" class="nav-link active">Contact</a>
            </nav>
        </header>

        <main class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="support-card w-full max-w-lg glass rounded-2xl p-6 md:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center ring-1 ring-white/[0.06]">
                        <svg class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-white">Report a Bug</h1>
                        <p class="text-xs text-white/40 mt-0.5">Found something broken? Let us know.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('support.submit') }}">
                    @csrf

                    <div class="floating-label-group mb-4">
                        <input type="text" id="support-name" name="name" placeholder="Your name" required maxlength="255" value="{{ old('name') }}"
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-4 pb-2 text-sm text-white
                                      focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500/50
                                      transition-all duration-300">
                        <label for="support-name"
                               class="absolute left-4 top-3.5 text-xs text-white/30 transition-all duration-300 pointer-events-none">
                            NAME
                        </label>
                        @error('name')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="floating-label-group mb-4">
                        <input type="email" id="support-email" name="email" placeholder="Email" required maxlength="255" value="{{ old('email') }}"
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-4 pb-2 text-sm text-white
                                      focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500/50
                                      transition-all duration-300">
                        <label for="support-email"
                               class="absolute left-4 top-3.5 text-xs text-white/30 transition-all duration-300 pointer-events-none">
                            EMAIL
                        </label>
                        @error('email')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="floating-label-group mb-5">
                        <textarea id="support-message" name="message" placeholder="Message" required maxlength="5000" rows="5"
                                  class="w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-4 pb-2 text-sm text-white
                                         focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500/50
                                         transition-all duration-300 resize-none">{{ old('message') }}</textarea>
                        <label for="support-message"
                               class="absolute left-4 top-3.5 text-xs text-white/30 transition-all duration-300 pointer-events-none">
                            MESSAGE
                        </label>
                        @error('message')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="press-effect w-full py-3 rounded-xl bg-green-500 hover:bg-green-400 active:bg-green-600
                                   text-black font-bold uppercase tracking-wider text-sm transition-all duration-200
                                   shadow-lg shadow-green-500/20 hover:shadow-green-500/40 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M22 2L11 13"/>
                            <path d="M22 2l-7 20-4-9-9-4 20-7z"/>
                        </svg>
                        Send Report
                    </button>
                </form>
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
