import './mic-effects.js';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import QRCode from 'qrcode';

window.Pusher = Pusher;

let player = null;
let currentVideoId = null;
let currentQueueId = null;
let isCelebrationShown = false;
let celebrationTimer = null;
let youtubeSearchDebounce = null;
let guestSearchDebounce = null;
let echo = null;
let roomPollInterval = null;
let currentShownRating = null;
let currentScore = 0;
let scoreAnimFrame = null;

const RATINGS = [
    { label: '★ EXCELLENT!', minScore: 85, maxScore: 100 },
    { label: '★ VERY GOOD!', minScore: 70, maxScore: 84 },
    { label: '★ GOOD!', minScore: 50, maxScore: 69 },
];

function extractVideoId(url) {
    try {
        const u = new URL(url);
        return u.searchParams.get('v') || u.pathname.replace('/', '');
    } catch {
        return null;
    }
}

function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

function getRoomCode() {
    return window.KARAOKE?.roomCode || null;
}

function getGuestName() {
    return window.KARAOKE?.guestName || null;
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// ── Global press effect ──
let _pressedEl = null;
function initPressEffect() {
    document.addEventListener('mousedown', e => {
        const btn = e.target.closest('button, [role="button"], .press-effect');
        if (btn) { _pressedEl = btn; btn.style.transform = 'scale(0.97)'; }
    });
    document.addEventListener('mouseup', () => {
        if (_pressedEl) { _pressedEl.style.transform = ''; _pressedEl = null; }
    });
    document.addEventListener('mouseleave', () => {
        if (_pressedEl) { _pressedEl.style.transform = ''; _pressedEl = null; }
    });
}

// ── Magnetic cursor ──
function initMagneticEffect() {
    const isDesktop = window.matchMedia('(pointer: fine) and (hover: hover)').matches;
    if (!isDesktop) return;
    const buttons = document.querySelectorAll('.press-effect');
    buttons.forEach(btn => {
        btn.addEventListener('mousemove', e => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            const dist = Math.sqrt(x * x + y * y);
            const maxDist = Math.max(rect.width, rect.height) * 0.6;
            if (dist < maxDist) {
                const strength = (maxDist - dist) / maxDist;
                btn.style.setProperty('--mx', (x * 0.2 * strength) + 'px');
                btn.style.setProperty('--my', (y * 0.2 * strength) + 'px');
            }
        });
        btn.addEventListener('mouseleave', () => {
            btn.style.setProperty('--mx', '0px');
            btn.style.setProperty('--my', '0px');
        });
    });
}

// ── YouTube API ──
function loadYouTubeAPI() {
    if (typeof YT !== 'undefined' && YT.Player) {
        onYouTubeAPIReady();
        return;
    }
    const tag = document.createElement('script');
    tag.src = 'https://www.youtube.com/iframe_api';
    const first = document.getElementsByTagName('script')[0];
    first.parentNode.insertBefore(tag, first);
}

window.onYouTubeIframeAPIReady = function () {
    if (document.getElementById('youtube-player') && !player) {
        createPlayer();
    }
};

function createPlayer(videoId) {
    const container = document.getElementById('youtube-player');
    if (!container) return;

    if (player) {
        player.destroy();
        player = null;
    }

    player = new YT.Player('youtube-player', {
        height: '100%',
        width: '100%',
        videoId: videoId || '',
        playerVars: {
            autoplay: 1,
            controls: 1,
            rel: 0,
            modestbranding: 1,
            playsinline: 1,
            origin: window.location.origin,
        },
        events: {
            onReady: onPlayerReady,
            onStateChange: onPlayerStateChange,
            onError: onPlayerError,
        },
    });
}

function onPlayerReady(event) {
    if (event.target.getVideoData().title) {
        event.target.playVideo();
    }
}

function onPlayerStateChange(event) {
    if (event.data === YT.PlayerState.ENDED) {
        showCelebration();
    }
    if (event.data === YT.PlayerState.PLAYING) {
        window.KARAOKE.isPlaying = true;
        document.getElementById('playing-indicator')?.classList.remove('opacity-0');
        toggleVideoGlow(true);
    }
    if (event.data === YT.PlayerState.PAUSED || event.data === YT.PlayerState.CUED) {
        window.KARAOKE.isPlaying = false;
        document.getElementById('playing-indicator')?.classList.add('opacity-0');
        toggleVideoGlow(false);
    }
}

function toggleVideoGlow(active) {
    const glow = document.getElementById('video-glow');
    if (!glow) return;
    if (active) {
        glow.style.opacity = '1';
        glow.style.boxShadow = 'inset 0 0 0 1px rgba(34,197,94,0.3), 0 0 30px rgba(34,197,94,0.05)';
    } else {
        glow.style.opacity = '0';
    }
}

function onPlayerError(event) {
    const errors = {
        2: 'Invalid video ID',
        5: 'HTML5 player error',
        100: 'Video not found or removed',
        101: 'Embedding not allowed by uploader',
        150: 'Embedding not allowed by uploader',
    };
    showToast(errors[event.data] || 'Playback error', 'error');
    setTimeout(() => {
        const roomCode = getRoomCode();
        if (roomCode) ajaxPost(`/r/${roomCode}/queue/next`, { _token: getCSRFToken() }, () => afterAction());
    }, 3000);
}

function loadVideo(videoId, queueId, songData) {
    currentVideoId = videoId;
    currentQueueId = queueId;

    if (!player) {
        createPlayer(videoId);
        setTimeout(() => {
            if (player && videoId) {
                player.loadVideoById(videoId);
            }
        }, 1000);
    } else {
        player.loadVideoById(videoId);
    }

    document.getElementById('player-empty')?.classList.add('hidden');
    document.getElementById('player-active')?.classList.remove('hidden');

    if (songData) {
        document.getElementById('player-title').textContent = songData.title;
        document.getElementById('player-artist').textContent = songData.artist;
        const addedByEl = document.getElementById('player-added-by');
        if (addedByEl && songData.added_by) {
            addedByEl.textContent = `added by ${songData.added_by}`;
        }
    }
}

function stopVideo() {
    if (player) {
        player.stopVideo();
    }
    currentVideoId = null;
    currentQueueId = null;
    toggleVideoGlow(false);
}

function setSpeed(speed) {
    if (player && player.setPlaybackRate) {
        player.setPlaybackRate(speed);
    }
}

// ── Celebration + Confetti + Score ──
function createConfetti() {
    const container = document.getElementById('confetti-container');
    if (!container) return;
    const emojis = ['🎊', '✨', '⭐', '🎉', '🌟', '💫', '🎤', '🎵'];
    for (let i = 0; i < 30; i++) {
        const el = document.createElement('span');
        el.textContent = emojis[Math.floor(Math.random() * emojis.length)];
        el.className = 'absolute text-lg pointer-events-none';
        el.style.left = Math.random() * 100 + '%';
        el.style.top = '-5%';
        const drift = (Math.random() - 0.5) * 200;
        const duration = 2 + Math.random() * 2;
        const delay = Math.random() * 0.5;
        el.style.animation = `confettiFall ${duration}s ease-out ${delay}s forwards`;
        el.style.setProperty('--drift', drift + 'px');
        container.appendChild(el);
    }
}

function animateScore(target) {
    const el = document.getElementById('celebration-score');
    if (!el) return;
    if (scoreAnimFrame) cancelAnimationFrame(scoreAnimFrame);
    currentScore = 0;
    el.textContent = '0';
    const duration = 800;
    const start = performance.now();

    function tick(now) {
        const elapsed = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        currentScore = Math.round(eased * target);
        el.textContent = currentScore;
        if (progress < 1) {
            scoreAnimFrame = requestAnimationFrame(tick);
        }
    }
    scoreAnimFrame = requestAnimationFrame(tick);
}

function showCelebration() {
    if (isCelebrationShown) return;
    isCelebrationShown = true;

    const overlay = document.getElementById('celebrationOverlay');
    const content = document.getElementById('celebrationContent');
    if (!overlay || !content) return;

    const title = document.getElementById('player-title')?.textContent || '';
    const artist = document.getElementById('player-artist')?.textContent || '';

    document.getElementById('celebration-title').textContent = title;
    document.getElementById('celebration-artist').textContent = `— ${artist}`;

    const rating = RATINGS[Math.floor(Math.random() * RATINGS.length)];
    currentShownRating = rating;
    const score = Math.floor(Math.random() * (rating.maxScore - rating.minScore + 1)) + rating.minScore;
    document.getElementById('celebrationRating').textContent = rating.label;
    document.getElementById('celebration-score').textContent = '0';

    animateScore(score);
    createConfetti();

    content.classList.remove('scale-90');
    overlay.classList.remove('pointer-events-none');
    overlay.classList.remove('opacity-0');
    requestAnimationFrame(() => {
        content.classList.add('scale-100');
    });

    // Start circular timer
    const ring = document.getElementById('timer-ring');
    if (ring) {
        ring.style.transition = 'none';
        ring.style.strokeDashoffset = '94.25';
        requestAnimationFrame(() => {
            ring.style.transition = 'stroke-dashoffset 3s linear';
            ring.style.strokeDashoffset = '0';
        });
    }

    let countdown = 3;
    const timerEl = document.getElementById('celebrationTimer');
    timerEl.textContent = countdown;

    celebrationTimer = setInterval(() => {
        countdown--;
        timerEl.textContent = countdown;
        if (countdown <= 0) {
            clearInterval(celebrationTimer);
            dismissCelebration();
        }
    }, 1000);
}

window.dismissCelebration = function () {
    if (!isCelebrationShown) return;

    if (celebrationTimer) {
        clearInterval(celebrationTimer);
        celebrationTimer = null;
    }
    if (scoreAnimFrame) {
        cancelAnimationFrame(scoreAnimFrame);
        scoreAnimFrame = null;
    }

    const score = currentShownRating
        ? Math.floor(Math.random() * (currentShownRating.maxScore - currentShownRating.minScore + 1)) + currentShownRating.minScore
        : null;

    const overlay = document.getElementById('celebrationOverlay');
    const content = document.getElementById('celebrationContent');
    if (overlay) overlay.classList.add('opacity-0');
    if (content) content.classList.add('scale-90');

    setTimeout(async () => {
        if (overlay) overlay.classList.add('pointer-events-none');

        // Clean confetti
        const confettiEl = document.getElementById('confetti-container');
        if (confettiEl) confettiEl.innerHTML = '';

        isCelebrationShown = false;
        currentShownRating = null;

        const roomCode = getRoomCode();

        if (roomCode && currentQueueId && score !== null) {
            try {
                await fetch(`/r/${roomCode}/queue/${currentQueueId}/rate`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCSRFToken(),
                    },
                    body: JSON.stringify({ score }),
                });
            } catch (e) {
                // best-effort score write
            }
        }

        if (roomCode) ajaxPost(`/r/${roomCode}/queue/next`, { _token: getCSRFToken() }, () => afterAction());
    }, 400);
};

// ── Toast ──
function showToast(message, type) {
    const toast = document.getElementById('toast');
    if (!toast) return;

    const icon = type === 'error'
        ? '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>'
        : '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';

    toast.innerHTML = `${icon}<span>${message}</span>`;
    toast.className = `fixed bottom-6 left-1/2 -translate-x-1/2 z-[60] px-5 py-3 rounded-xl text-xs font-semibold shadow-2xl transition-all duration-400 pointer-events-auto translate-y-0 opacity-100 flex items-center gap-2.5 ${
        type === 'error'
            ? 'bg-red-500/90 text-white'
            : 'bg-green-500/90 text-white'
    }`;

    clearTimeout(toast._hideTimer);
    toast._hideTimer = setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-4');
        toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
    }, 3000);
}

function afterAction() {
    const roomCode = getRoomCode();
    if (roomCode) fetchNowPlaying(roomCode);
}

function fetchNowPlaying(roomCode) {
    fetch(`/r/${roomCode}/now-playing`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    })
        .then(r => r.json())
        .then(data => {
            updatePlayer(data);
            updateQueue(data);
        })
        .catch(() => {});
}

function updatePlayer(data) {
    const current = data.current;
    if (window.KARAOKE) window.KARAOKE.currentSongId = current?.song_id ?? null;

    if (current) {
        const videoId = extractVideoId(current.youtube_url) || current.video_id;

        if (currentVideoId !== videoId) {
            loadVideo(videoId, current.id, current);
        }

        document.getElementById('player-empty')?.classList.add('hidden');
        document.getElementById('player-active')?.classList.remove('hidden');
    } else {
        document.getElementById('player-empty')?.classList.remove('hidden');
        document.getElementById('player-active')?.classList.add('hidden');
        if (currentVideoId) {
            stopVideo();
            currentVideoId = null;
            currentQueueId = null;
        }
    }

    updateNowSinging(current);
    updateGuestNowPlaying(current);
}

function updateNowSinging(current) {
    const container = document.getElementById('now-singing');
    const empty = document.getElementById('now-singing-empty');
    const singerEl = document.getElementById('current-singer');

    if (!container || !empty) return;

    if (current && current.added_by) {
        container.classList.remove('hidden');
        empty.classList.add('hidden');
        if (singerEl) singerEl.textContent = current.added_by;
    } else {
        container.classList.add('hidden');
        empty.classList.remove('hidden');
    }
}

function updateGuestNowPlaying(current) {
    const card = document.getElementById('guest-now-playing');
    if (!card) return;

    if (current) {
        card.classList.remove('hidden');
        card.className = 'mx-4 mb-3 px-4 py-3 flex items-center gap-3 rounded-[var(--radius-glass)] animate-fade-slide-down overflow-hidden relative';
        card.style.background = 'linear-gradient(135deg,#15803d,#166534)';
        document.getElementById('guest-now-title').textContent = current.title || '';
        document.getElementById('guest-now-added').textContent = current.added_by ? `by ${current.added_by}` : '';

        const thumb = document.getElementById('guest-now-thumb');
        if (thumb && current.video_id) {
            thumb.src = `https://img.youtube.com/vi/${current.video_id}/default.jpg`;
            thumb.style.display = '';
            thumb.onerror = function () { this.style.display = 'none'; };
        }

        const skipBtn = document.getElementById('guest-skip-my-song');
        if (skipBtn) {
            const myName = getGuestName();
            if (myName && current.added_by === myName) {
                skipBtn.classList.remove('hidden');
            } else {
                skipBtn.classList.add('hidden');
            }
        }
    } else {
        card.classList.add('hidden');
    }
}

function updateQueue(data) {
    const queue = data.queue || [];

    updateHostQueue(queue);
    updateGuestQueue(queue);
    updateGuestMySongs(queue);
}

function updateHostQueue(queue) {
    const nextCard = document.getElementById('next-song-card');
    const nextTitle = document.getElementById('next-song-title');
    const nextAdded = document.getElementById('next-song-added');
    const onDeck = document.getElementById('on-deck');
    const countMore = document.getElementById('queue-count-more');
    const emptyTab = document.getElementById('queue-empty-tab');

    if (!nextCard) return;

    const roomCode = getRoomCode();

    if (queue.length === 0) {
        nextCard.classList.add('hidden');
        if (onDeck) onDeck.innerHTML = '';
        if (countMore) countMore.classList.add('hidden');
        if (emptyTab) emptyTab.classList.remove('hidden');
        return;
    }

    if (emptyTab) emptyTab.classList.add('hidden');

    const first = queue[0];
    nextTitle.textContent = first.title;
    nextAdded.textContent = first.added_by ? `added by ${first.added_by}` : '';
    nextCard.classList.remove('hidden');

    const rest = queue.slice(1);
    if (onDeck) {
        const showRemove = window.KARAOKE?.isHost;
        onDeck.innerHTML = rest.map((item, i) => {
            return `
            <div class="flex items-center gap-2 px-3 py-2.5 rounded-xl transition-all duration-300 group animate-fade-slide-up delay-${Math.min(i + 1, 8)}" style="background:rgba(255,255,255,0.02);animation-fill-mode:both">
                <span class="text-[10px] font-mono text-white/20 w-6 shrink-0">${i + 2}.</span>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-medium text-white/80 truncate leading-tight">${escapeHtml(item.title)}</p>
                    <p class="text-[10px] text-white/40 truncate">${escapeHtml(item.artist || '')}${item.added_by ? ` · ${escapeHtml(item.added_by)}` : ''}</p>
                </div>
                ${showRemove ? `
                <form action="/r/${roomCode}/queue/${item.id}" method="POST" class="js-ajax opacity-0 group-hover:opacity-100 transition-opacity duration-200 shrink-0" novalidate>
                    <input type="hidden" name="_token" value="${getCSRFToken()}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="text-white/20 hover:text-red-400 transition-colors duration-200 bg-transparent border-none cursor-pointer p-1 press-effect">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </form>` : ''}
            </div>`;
        }).join('');
    }

    if (countMore) {
        if (rest.length > 5) {
            countMore.textContent = `and ${rest.length - 5} more songs in queue`;
            countMore.classList.remove('hidden');
        } else {
            countMore.classList.add('hidden');
        }
    }
}

function updateGuestQueue(queue) {
    const container = document.getElementById('guest-tab-queue');
    if (!container) return;

    if (queue.length === 0) {
        container.innerHTML = `
        <div class="flex flex-col items-center justify-center text-center text-white/20 py-10">
            <svg class="w-10 h-10 text-white/[0.06] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 1.105 3 2zM9 10l12-3"/></svg>
            <p class="text-sm">The queue is empty.</p>
            <p class="text-xs mt-1 text-white/20">Search for songs above to add them!</p>
        </div>`;
        return;
    }

    container.innerHTML = queue.map((item, i) => `
        <div class="flex items-center gap-3 px-3 py-3 rounded-2xl animate-fade-slide-up delay-${Math.min(i + 1, 8)}" style="background:rgba(255,255,255,0.02);animation-fill-mode:both">
            <span class="text-xs font-mono text-white/20 w-6 shrink-0 text-center">${i + 1}</span>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-white/90 truncate leading-tight">${escapeHtml(item.title)}</p>
                <p class="text-xs text-white/40 truncate">${escapeHtml(item.artist || '')}${item.added_by ? ` · ${escapeHtml(item.added_by)}` : ''}</p>
            </div>
        </div>
    `).join('');
}

function updateGuestMySongs(queue) {
    const container = document.getElementById('mysong-list');
    const empty = document.getElementById('mysong-empty');
    if (!container) return;

    const myName = getGuestName();
    const mySongs = myName ? queue.filter(item => item.added_by === myName) : [];

    if (mySongs.length === 0) {
        container.innerHTML = '';
        if (empty) empty.classList.remove('hidden');
        return;
    }

    if (empty) empty.classList.add('hidden');

    container.innerHTML = mySongs.map((item, i) => `
        <div class="flex items-center gap-3 px-3 py-3 rounded-2xl animate-fade-slide-up delay-${Math.min(i + 1, 8)}" style="background:rgba(255,255,255,0.02);animation-fill-mode:both">
            <span class="text-xs font-mono text-white/20 w-6 shrink-0 text-center">${i + 1}</span>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-white/90 truncate leading-tight">${escapeHtml(item.title)}</p>
                <p class="text-xs text-white/40 truncate">${escapeHtml(item.artist || '')}</p>
            </div>
            <span class="text-[10px] text-green-400/60 font-semibold">you</span>
        </div>
    `).join('');
}

function startRoomPolling(roomCode) {
    if (roomPollInterval) clearInterval(roomPollInterval);
    roomPollInterval = setInterval(() => fetchNowPlaying(roomCode), 3000);
}

function stopRoomPolling() {
    if (roomPollInterval) {
        clearInterval(roomPollInterval);
        roomPollInterval = null;
    }
}

function initEcho(roomCode) {
    if (echo) {
        echo.disconnect();
    }

    try {
        echo = new Echo({
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: import.meta.env.VITE_REVERB_HOST,
            wsPort: Number(import.meta.env.VITE_REVERB_PORT),
            forceTLS: false,
            enabledTransports: ['ws', 'wss'],
        });

        echo.channel(`room.${roomCode}`)
            .listen('QueueUpdated', (data) => {
                updatePlayer(data);
                updateQueue(data);
            });

        echo.connector.pusher.connection.bind('connected', function () {
            stopRoomPolling();
        });

        echo.connector.pusher.connection.bind('error', function (err) {
            console.warn('WebSocket error, falling back to polling', err);
            startRoomPolling(roomCode);
        });

        echo.connector.pusher.connection.bind('disconnected', function () {
            console.warn('WebSocket disconnected, falling back to polling');
            startRoomPolling(roomCode);
        });
    } catch (e) {
        console.warn('Echo initialization failed, falling back to polling:', e);
        startRoomPolling(roomCode);
    }
}

// ── YouTube Search (Host sidebar dropdown) ──
function initYouTubeSearch(roomCode) {
    const input = document.getElementById('youtube-search-input');
    const dropdown = document.getElementById('youtube-results');
    const resultsList = document.getElementById('youtube-results-list');
    const loading = document.getElementById('youtube-loading');

    if (!input) return;

    function hideDropdown() {
        if (dropdown) dropdown.classList.add('hidden');
        if (loading) loading.classList.add('hidden');
    }

    function showDropdown() {
        if (dropdown) dropdown.classList.remove('hidden');
    }

    input.addEventListener('focus', function () {
        if (this.value.trim().length >= 2 && resultsList?.children.length) {
            showDropdown();
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('#youtube-search-input') && !e.target.closest('#youtube-results') && !e.target.closest('#youtube-loading')) {
            hideDropdown();
        }
    });

    input.addEventListener('input', function () {
        clearTimeout(youtubeSearchDebounce);
        const q = this.value.trim();
        if (q.length < 2) {
            hideDropdown();
            if (resultsList) resultsList.innerHTML = '';
            return;
        }

        youtubeSearchDebounce = setTimeout(() => {
            if (loading) loading.classList.remove('hidden');
            hideDropdown();

            fetch(`/api/youtube/search?q=${encodeURIComponent(q)}`, {
                headers: { 'Accept': 'application/json' },
            })
                .then(r => r.json())
                .then(data => {
                    if (loading) loading.classList.add('hidden');
                    if (data.error) {
                        showToast(data.error, 'error');
                        return;
                    }
                    renderYouTubeResults(data, roomCode);
                    showDropdown();
                })
                .catch(() => {
                    if (loading) loading.classList.add('hidden');
                    showToast('Search failed.', 'error');
                });
        }, 400);
    });
}

function renderYouTubeResults(videos, roomCode) {
    const container = document.getElementById('youtube-results-list');
    if (!container) return;

    if (videos.length === 0) {
        container.innerHTML = `<div class="text-center py-8 text-white/20 text-xs">No results found.</div>`;
        return;
    }

    container.innerHTML = videos.map((v, i) => {
        const title = escapeHtml(v.title);
        const channel = escapeHtml(v.channel);
        return `
        <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 hover:bg-white/[0.04] group cursor-default animate-fade-slide-up delay-${Math.min(i + 1, 8)}" style="animation-fill-mode:both">
            <img src="${v.thumbnail || ''}" alt="" class="w-14 h-10 rounded-lg object-cover shrink-0 bg-white/5 ring-1 ring-white/[0.04]"
                 loading="lazy" onerror="this.style.display='none'">
            <div class="flex-1 min-w-0">
                <p class="text-[13px] font-semibold text-white/90 truncate leading-snug">${title}</p>
                <p class="text-[11px] text-white/40 truncate flex items-center gap-1 mt-0.5">${channel}</p>
            </div>
            <button type="button" data-youtube-add="${v.video_id}" data-youtube-title="${title}" data-youtube-channel="${channel}"
                    class="press-effect shrink-0 px-3 py-1.5 text-xs font-bold rounded-full bg-green-500/10 text-green-400 hover:bg-green-500/20 transition-all duration-200 whitespace-nowrap">
                + Add
            </button>
        </div>`;
    }).join('');
}

// ── QR ──
function initQRCode() {
    const container = document.getElementById('qrcode');
    if (!container) return;

    const roomUrl = window.location.href;
    QRCode.toCanvas(roomUrl, { width: 200 }, function (err, canvas) {
        if (err) {
            console.error('QR generation failed:', err);
            return;
        }
        canvas.style.borderRadius = '12px';
        container.appendChild(canvas);
    });
}

function initSidebarQR() {
    const container = document.getElementById('sidebar-qrcode');
    if (!container) return;

    const roomUrl = window.location.href;
    QRCode.toCanvas(roomUrl, { width: 46 }, function (err, canvas) {
        if (err) {
            console.error('Sidebar QR generation failed:', err);
            return;
        }
        canvas.style.borderRadius = '6px';
        container.appendChild(canvas);
    });
}

window.closeQRModal = function () {
    const overlay = document.getElementById('qrModalOverlay');
    const content = document.getElementById('qrModalContent');
    if (!overlay) return;
    overlay.classList.add('opacity-0');
    if (content) {
        content.classList.remove('scale-100');
        content.classList.add('scale-90');
    }
    setTimeout(() => overlay.classList.add('pointer-events-none'), 400);
};

function openQRModal() {
    const overlay = document.getElementById('qrModalOverlay');
    const content = document.getElementById('qrModalContent');
    if (!overlay || !content) return;
    overlay.classList.remove('pointer-events-none', 'opacity-0');
    requestAnimationFrame(() => {
        content.classList.remove('scale-90');
        content.classList.add('scale-100');
    });
}

function initCopyLink() {
    const btn = document.getElementById('btn-copy-link');
    if (!btn) return;

    btn.addEventListener('click', function () {
        navigator.clipboard.writeText(window.location.href).then(() => {
            showToast('Link copied!', 'success');
        }).catch(() => {
            showToast('Failed to copy link.', 'error');
        });
    });
}

// ── AJAX ──
function ajaxPost(url, body, callback) {
    const headers = {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCSRFToken(),
    };

    fetch(url, {
        method: 'POST',
        body: JSON.stringify(body),
        headers: headers,
    })
        .then(r => {
            if (r.headers.get('content-type')?.includes('application/json')) {
                return r.json().then(data => ({ status: r.status, data }));
            }
            return { status: r.status, data: null };
        })
        .then(({ status, data }) => {
            if (data?.error) {
                showToast(data.error, 'error');
            } else if (data?.message) {
                showToast(data.message, 'success');
            } else if (status >= 200 && status < 300) {
                showToast('Done!', 'success');
            }
            if (callback) callback(data, status);
        })
        .catch(() => showToast('Something went wrong.', 'error'));
}

function handleAjaxSubmit(e) {
    const form = e.target.closest('form.js-ajax');
    if (!form) return;
    e.preventDefault();

    const formData = new FormData(form);
    const action = form.getAttribute('action');

    const body = {};
    for (const [key, value] of formData.entries()) {
        body[key] = value;
    }

    ajaxPost(action, body, () => afterAction());
}

function handleYouTubeAdd(e) {
    const btn = e.target.closest('[data-youtube-add]');
    if (!btn) return;
    e.preventDefault();

    const videoId = btn.dataset.youtubeAdd;
    const title = btn.dataset.youtubeTitle;
    const channel = btn.dataset.youtubeChannel;
    const roomCode = getRoomCode();

    if (!roomCode) return;

    ajaxPost(`/r/${roomCode}/queue/add`, {
        _token: getCSRFToken(),
        video_id: videoId,
        title: title,
        artist: channel,
    }, () => afterAction());
}

// ── Host Tabs ──
function initHostTabs() {
    const tabs = document.querySelectorAll('.sidebar-tab');
    if (!tabs.length) return;

    tabs.forEach(btn => {
        btn.addEventListener('click', function () {
            tabs.forEach(b => {
                b.classList.remove('bg-green-500/15', 'text-green-400');
                b.classList.add('bg-transparent', 'text-white/30');
            });
            this.classList.remove('bg-transparent', 'text-white/30');
            this.classList.add('bg-green-500/15', 'text-green-400');

            const tab = this.dataset.tab;
            document.querySelectorAll('.tab-content').forEach(el => {
                el.classList.add('hidden');
                el.classList.remove('animate-fade-slide-up');
            });
            const target = document.getElementById(`tab-${tab}`);
            if (target) {
                target.classList.remove('hidden');
                target.classList.add('animate-fade-slide-up');
            }

            if (tab === 'scores') {
                const roomCode = getRoomCode();
                if (roomCode) fetchLeaderboard(roomCode, {
                    targetId: 'leaderboard-list',
                    loadingId: 'leaderboard-loading',
                    emptyId: 'leaderboard-empty',
                });
            }
        });
    });
}

// ── Guest Tabs ──
function initGuestTabs() {
    const tabs = document.querySelectorAll('.guest-tab');
    if (!tabs.length) return;

    tabs.forEach(btn => {
        btn.addEventListener('click', function () {
            tabs.forEach(b => {
                b.classList.remove('bg-green-500/15', 'text-green-400');
                b.classList.add('bg-transparent', 'text-white/30');
            });
            this.classList.remove('bg-transparent', 'text-white/30');
            this.classList.add('bg-green-500/15', 'text-green-400');

            const tab = this.dataset.tab;
            document.querySelectorAll('.guest-tab-content').forEach(el => {
                el.classList.add('hidden');
                el.classList.remove('animate-fade-slide-up');
            });
            const target = document.getElementById(`guest-tab-${tab}`);
            if (target) {
                target.classList.remove('hidden');
                target.classList.add('animate-fade-slide-up');
            }

            document.getElementById('guest-search-results')?.classList.add('hidden');

            if (tab === 'scores') {
                const roomCode = getRoomCode();
                if (roomCode) fetchLeaderboard(roomCode, {
                    targetId: 'guest-leaderboard-list',
                    loadingId: 'guest-leaderboard-loading',
                    emptyId: 'guest-leaderboard-empty',
                });
            }
        });
    });
}

// ── Leaderboard ──
function fetchLeaderboard(roomCode, { targetId, loadingId, emptyId } = {}) {
    const target = document.getElementById(targetId);
    const loading = document.getElementById(loadingId);
    const empty = document.getElementById(emptyId);

    if (!target) return;
    if (loading) loading.classList.remove('hidden');
    if (empty) empty.classList.add('hidden');
    target.innerHTML = '';

    fetch(`/r/${roomCode}/leaderboard`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    })
        .then(r => r.json())
        .then(scores => {
            if (loading) loading.classList.add('hidden');
            renderLeaderboard(scores, { targetId, emptyId });
        })
        .catch(() => {
            if (loading) loading.classList.add('hidden');
            target.innerHTML = '<p class="text-center text-white/20 py-4 text-xs">Failed to load scores.</p>';
        });
}

function renderLeaderboard(scores, { targetId, emptyId } = {}) {
    const target = document.getElementById(targetId);
    const empty = document.getElementById(emptyId);
    if (!target) return;

    if (scores.length === 0) {
        target.innerHTML = '';
        if (empty) empty.classList.remove('hidden');
        return;
    }

    if (empty) empty.classList.add('hidden');

    const maxScore = scores[0]?.score || 1;

    target.innerHTML = scores.map((entry, i) => {
        const isMe = getGuestName() && entry.user === getGuestName();
        const barWidth = Math.max(4, (entry.score / maxScore) * 100);
        const medal = i === 0 ? '🥇' : i === 1 ? '🥈' : i === 2 ? '🥉' : `<span class="text-white/20 text-xs font-mono">${i + 1}</span>`;

        return `
        <div class="relative overflow-hidden rounded-xl px-4 py-3 animate-fade-slide-up delay-${Math.min(i + 1, 8)} ${isMe ? 'ring-1 ring-green-500/20' : ''}" style="background:rgba(255,255,255,0.02);animation-fill-mode:both">
            <div class="absolute inset-0 rounded-xl" style="background:linear-gradient(90deg,rgba(34,197,94,0.12),rgba(34,197,94,0.04));width:${barWidth}%;animation:scoreFill 0.6s ease-out both"></div>
            <div class="relative flex items-center gap-3">
                <span class="text-sm w-7 shrink-0 text-center flex items-center justify-center">${medal}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">
                        ${escapeHtml(entry.user || 'Anonymous')}
                        ${isMe ? '<span class="text-[10px] text-green-400 ml-1">(you)</span>' : ''}
                    </p>
                    <p class="text-[10px] text-white/40">${entry.songs} song${entry.songs !== 1 ? 's' : ''}</p>
                </div>
                <span class="text-lg font-black text-green-400">${entry.score}</span>
            </div>
        </div>`;
    }).join('');
}

// ── Popular Songs ──
function fetchPopularSongs() {
    const list = document.getElementById('popular-list');
    const loading = document.getElementById('popular-loading');
    if (!list || !loading) return;

    loading.classList.remove('hidden');
    list.innerHTML = '';

    fetch('/api/popular-songs', {
        headers: { 'Accept': 'application/json' },
    })
        .then(r => r.json())
        .then(songs => {
            loading.classList.add('hidden');
            renderPopularSongs(songs);
        })
        .catch(() => {
            loading.classList.add('hidden');
            list.innerHTML = '<p class="text-center text-white/20 py-4 text-xs">Failed to load popular songs.</p>';
        });
}

function renderPopularSongs(songs) {
    const container = document.getElementById('popular-list');
    if (!container) return;

    if (!songs || songs.length === 0) {
        container.innerHTML = '<p class="text-center text-white/20 py-4 text-xs">No popular songs yet.</p>';
        return;
    }

    const roomCode = getRoomCode();

    container.innerHTML = songs.map((s, i) => {
        const title = escapeHtml(s.title || 'Unknown');
        const channel = escapeHtml(s.channel || '');
        const fireEmoji = i < 3 ? ' 🔥' : '';
        return `
        <div class="flex items-center gap-3 px-3 py-3 rounded-2xl transition-all duration-200 hover:bg-white/[0.02] animate-fade-slide-up delay-${Math.min(i + 1, 8)}" style="background:rgba(255,255,255,0.02);animation-fill-mode:both">
            <img src="${s.thumbnail || ''}" alt="" class="w-12 h-9 rounded-lg object-cover shrink-0 bg-white/5 ring-1 ring-white/[0.04]"
                 loading="lazy" onerror="this.style.display='none'">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-white/90 truncate leading-tight">${title}</p>
                <p class="text-xs text-white/40 truncate">${channel}</p>
                <p class="text-[10px] text-green-400/60 mt-0.5">${s.request_count || 0} request${s.request_count !== 1 ? 's' : ''}${fireEmoji}</p>
            </div>
            <button type="button" data-youtube-add="${s.video_id}" data-youtube-title="${title}" data-youtube-channel="${channel}"
                    class="press-effect px-2.5 py-1.5 text-[10px] font-bold rounded-full bg-green-500/10 text-green-400 hover:bg-green-500/20 transition-all duration-200 shrink-0 whitespace-nowrap">
                + Queue
            </button>
        </div>`;
    }).join('');
}

// ── Guest Search ──
function initGuestSearch(roomCode) {
    const input = document.getElementById('guest-search-input');
    const goBtn = document.getElementById('guest-search-go');
    const clearBtn = document.getElementById('guest-search-clear');
    const results = document.getElementById('guest-search-results');
    const tabContents = document.querySelectorAll('.guest-tab-content');

    if (!input) return;

    function doSearch(q) {
        q = q.trim();
        if (q.length < 2) return;

        results.classList.remove('hidden');
        results.innerHTML = `
        <div class="flex flex-col gap-2 py-4">
            <div class="skeleton h-16 w-full rounded-xl"></div>
            <div class="skeleton h-16 w-full rounded-xl"></div>
            <div class="skeleton h-16 w-3/4 rounded-xl"></div>
        </div>`;

        tabContents.forEach(el => el.classList.add('hidden'));

        fetch(`/api/youtube/search?q=${encodeURIComponent(q)}`, {
            headers: { 'Accept': 'application/json' },
        })
            .then(r => r.json())
            .then(data => {
                if (data.error) {
                    results.innerHTML = `<p class="text-center text-white/20 py-8 text-xs">${escapeHtml(data.error)}</p>`;
                    return;
                }
                renderGuestSearchResults(data, roomCode);
            })
            .catch(() => {
                results.innerHTML = '<p class="text-center text-white/20 py-8 text-xs">Search failed.</p>';
            });
    }

    input.addEventListener('input', function () {
        clearTimeout(guestSearchDebounce);
        const q = this.value.trim();
        if (q.length > 0) {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }

        guestSearchDebounce = setTimeout(() => {
            if (q.length >= 2) {
                doSearch(q);
            } else {
                results.classList.add('hidden');
                tabContents.forEach(el => el.classList.remove('hidden'));
            }
        }, 400);
    });

    goBtn?.addEventListener('click', function () {
        doSearch(input.value);
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            doSearch(this.value);
        }
    });

    clearBtn?.addEventListener('click', function () {
        input.value = '';
        clearBtn.classList.add('hidden');
        results.classList.add('hidden');
        document.querySelector('.guest-tab[data-tab="popular"]')?.click();
    });
}

function renderGuestSearchResults(videos, roomCode) {
    const container = document.getElementById('guest-search-results');
    if (!container) return;

    if (videos.length === 0) {
        container.innerHTML = '<p class="text-center text-white/20 py-8 text-xs">No results found.</p>';
        return;
    }

    container.innerHTML = videos.map((v, i) => {
        const title = escapeHtml(v.title);
        const channel = escapeHtml(v.channel);
        return `
        <div class="flex items-center gap-3 px-3 py-3 rounded-2xl transition-all duration-200 hover:bg-white/[0.02] animate-fade-slide-up delay-${Math.min(i + 1, 8)}" style="background:rgba(255,255,255,0.02);animation-fill-mode:both">
            <img src="${v.thumbnail || ''}" alt="" class="w-14 h-10 rounded-lg object-cover shrink-0 bg-white/5 ring-1 ring-white/[0.04]"
                 loading="lazy" onerror="this.style.display='none'">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white/90 truncate leading-snug">${title}</p>
                <p class="text-xs text-white/40 truncate">${channel}</p>
            </div>
            <button type="button" data-youtube-add="${v.video_id}" data-youtube-title="${title}" data-youtube-channel="${channel}"
                    class="press-effect px-3 py-1.5 text-xs font-bold rounded-full bg-green-500/10 text-green-400 hover:bg-green-500/20 transition-all duration-200 shrink-0 whitespace-nowrap">
                + Queue
            </button>
        </div>`;
    }).join('');
}

// ── Mic Controls ──
function initMicControls() {
    const toggleBtn = document.getElementById('btn-mic-toggle');
    const themesBtn = document.getElementById('btn-mic-themes');
    const popover = document.getElementById('mic-themes-popover');

    toggleBtn?.addEventListener('click', async function () {
        if (window.MicEffects.isActive()) {
            window.MicEffects.toggle();
            this.textContent = 'OFF';
            this.classList.remove('bg-green-500/20', 'text-green-400');
            this.classList.add('bg-white/5', 'text-white/40');
        } else {
            const ok = await window.MicEffects.toggle();
            this.textContent = ok ? 'ON' : 'FAIL';
            if (ok) {
                this.classList.remove('bg-white/5', 'text-white/40');
                this.classList.add('bg-green-500/20', 'text-green-400');
            } else {
                showToast('Mic access denied or unavailable.', 'error');
            }
        }
    });

    themesBtn?.addEventListener('click', function (e) {
        e.stopPropagation();
        if (!popover) return;
        const hidden = popover.classList.contains('hidden');
        popover.classList.remove('hidden');
        requestAnimationFrame(() => {
            if (hidden) {
                popover.classList.remove('opacity-0', 'pointer-events-none', 'scale-95');
            } else {
                popover.classList.add('opacity-0', 'pointer-events-none', 'scale-95');
                setTimeout(() => popover.classList.add('hidden'), 200);
            }
        });
    });

    document.querySelectorAll('.mic-theme-option').forEach(el => {
        el.addEventListener('click', function () {
            const theme = this.dataset.theme;
            window.MicEffects.setTheme(theme);

            document.querySelectorAll('.mic-theme-option').forEach(o => {
                o.classList.remove('text-green-400', 'bg-white/5');
            });
            this.classList.add('text-green-400', 'bg-white/5');

            popover?.classList.add('opacity-0', 'pointer-events-none', 'scale-95');
            setTimeout(() => popover?.classList.add('hidden'), 200);
        });
    });

    document.addEventListener('click', function (e) {
        if (popover && !popover.classList.contains('hidden') && !e.target.closest('#mic-themes-wrapper')) {
            popover.classList.add('opacity-0', 'pointer-events-none', 'scale-95');
            setTimeout(() => popover.classList.add('hidden'), 200);
        }
    });
}

// ── Event Listeners ──
function initEventListeners() {
    document.getElementById('btn-stop')?.addEventListener('click', function () {
        stopVideo();
        const roomCode = getRoomCode();
        if (roomCode) ajaxPost(`/r/${roomCode}/queue/next`, { _token: getCSRFToken() }, () => afterAction());
    });

    document.getElementById('btn-speed')?.addEventListener('click', function () {
        const currentSpeed = parseFloat(this.dataset.speed);
        const newSpeed = currentSpeed === 1 ? 2 : 1;
        this.dataset.speed = newSpeed;
        this.textContent = newSpeed + 'x';
        setSpeed(newSpeed);
    });

    document.addEventListener('submit', handleAjaxSubmit);
    document.addEventListener('click', handleYouTubeAdd);

    document.getElementById('btn-show-qr')?.addEventListener('click', openQRModal);
    initCopyLink();

    document.getElementById('guest-skip-my-song')?.addEventListener('click', function () {
        const roomCode = getRoomCode();
        if (roomCode) ajaxPost(`/r/${roomCode}/queue/next`, { _token: getCSRFToken() }, () => afterAction());
    });
}

// ── Init ──
document.addEventListener('DOMContentLoaded', function () {
    loadYouTubeAPI();
    initPressEffect();
    initMagneticEffect();

    initEventListeners();
    initMicControls();

    if (document.querySelector('.sidebar-tab')) initHostTabs();
    if (document.querySelector('.guest-tab')) initGuestTabs();

    if (window.KARAOKE?.roomCode) {
        const rc = window.KARAOKE.roomCode;
        initEcho(rc);
        initYouTubeSearch(rc);
        initQRCode();
        fetchNowPlaying(rc);
        startRoomPolling(rc);

        if (document.getElementById('guest-tab-popular')) {
            fetchPopularSongs();
        }

        if (document.getElementById('guest-search-input')) {
            initGuestSearch(rc);
        }
    }
});
