import './mic-effects.js';

let player = null;
let currentVideoId = null;
let currentQueueId = null;
let isCelebrationShown = false;
let celebrationTimer = null;
let pollInterval = null;
let searchDebounce = null;

const RATINGS = [
    { label: '★ EXCELLENT!', emojis: '🎊 ✨ ⭐ 🎉' },
    { label: '★ VERY GOOD!', emojis: '🎉 👏 ⭐ ✨' },
    { label: '★ GOOD!', emojis: '✨ 🎊 👏 ⭐' },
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
    }
    if (event.data === YT.PlayerState.PAUSED || event.data === YT.PlayerState.CUED) {
        window.KARAOKE.isPlaying = false;
        document.getElementById('playing-indicator')?.classList.add('opacity-0');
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
        ajaxPost('/queue/next', { _token: getCSRFToken() }, () => afterAction());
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
        document.getElementById('player-song-number').textContent = `#${String(songData.song_number).padStart(4, '0')}`;
        document.getElementById('player-title').textContent = songData.title;
        document.getElementById('player-artist').textContent = songData.artist;
    }
}

function stopVideo() {
    if (player) {
        player.stopVideo();
    }
    currentVideoId = null;
}

function setSpeed(speed) {
    if (player && player.setPlaybackRate) {
        player.setPlaybackRate(speed);
    }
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
    document.getElementById('celebrationRating').textContent = rating.label;
    document.getElementById('celebrationEmojis').textContent = rating.emojis;

    content.classList.remove('scale-90');
    overlay.classList.remove('pointer-events-none');
    overlay.classList.remove('opacity-0');
    requestAnimationFrame(() => {
        content.classList.add('scale-100');
    });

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

    const overlay = document.getElementById('celebrationOverlay');
    const content = document.getElementById('celebrationContent');
    if (overlay) overlay.classList.add('opacity-0');
    if (content) content.classList.add('scale-90');

    setTimeout(() => {
        if (overlay) overlay.classList.add('pointer-events-none');
        isCelebrationShown = false;

        ajaxPost('/queue/next', { _token: getCSRFToken() }, () => afterAction());
    }, 400);
};

function showToast(message, type) {
    const toast = document.getElementById('toast');
    if (!toast) return;

    toast.textContent = message;
    toast.className = `fixed bottom-6 left-1/2 -translate-x-1/2 z-[60] px-5 py-2.5 rounded-xl text-xs font-semibold shadow-2xl transition-all duration-300 pointer-events-auto translate-y-0 opacity-100 ${
        type === 'error'
            ? 'bg-red-500/90 text-white'
            : 'bg-emerald-500/90 text-white'
    }`;

    clearTimeout(toast._hideTimer);
    toast._hideTimer = setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-4');
        toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
    }, 2500);
}

function afterAction() {
    pollNowPlaying();
    fetchSongList();
}

// ── Song list rendering ──

function fetchSongList(query) {
    const searchInput = document.getElementById('song-search');
    const q = query ?? searchInput?.value ?? '';

    fetch(`/songs/search?q=${encodeURIComponent(q)}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    })
        .then(r => r.json())
        .then(songs => {
            renderSongList(songs, 'song-list', true);
        })
        .catch(() => {});
}

function renderSongList(songs, containerId, showDelete) {
    const container = document.getElementById(containerId);
    if (!container) return;

    if (songs.length === 0) {
        container.innerHTML = `<p class="text-xs text-white/20 text-center py-8">No songs found.</p>`;
        return;
    }

    const currentSongId = window.KARAOKE.currentSongId;

    container.innerHTML = songs.map(song => {
        const isCurrent = currentSongId === song.id;
        return `
        <div class="flex items-center gap-1.5 px-2 py-1.5 rounded-lg transition-all duration-150 hover:bg-white/[0.03] ${isCurrent ? 'bg-cyan-500/10 ring-1 ring-cyan-500/20' : ''}">
            <span class="text-[11px] font-mono w-9 shrink-0 ${isCurrent ? 'text-cyan-400 font-semibold' : 'text-white/20'}">${String(song.song_number).padStart(4, '0')}</span>
            <div class="flex-1 min-w-0">
                <p class="text-[13px] font-medium text-white/80 truncate leading-tight">${escapeHtml(song.title)}</p>
                <p class="text-[11px] text-white/40 truncate leading-tight">${escapeHtml(song.artist)}</p>
            </div>
            <button type="button" data-queue-song="${song.song_number}"
                    class="p-1 rounded-md text-white/20 hover:text-cyan-400 hover:bg-cyan-500/10 transition-all duration-150 shrink-0"
                    title="Queue">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
            ${showDelete ? `
            <button type="button" data-delete-song="${song.id}" data-delete-title="${escapeHtml(song.title)}"
                    class="p-1 rounded-md text-white/20 hover:text-red-400 hover:bg-red-500/10 transition-all duration-150 shrink-0"
                    title="Delete">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>` : ''}
        </div>`;
    }).join('');
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// ── Polling ──

function pollNowPlaying() {
    fetch('/player/now-playing', {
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
    window.KARAOKE.currentSongId = current?.song_id ?? null;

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
}

function updateQueue(data) {
    const container = document.getElementById('queue-items');
    const countEl = document.getElementById('queue-count');

    if (!container) return;

    if (data.queue.length === 0) {
        container.innerHTML = `<p id="queue-empty" class="text-[11px] text-white/20 text-center py-6">Queue is empty</p>`;
        if (countEl) countEl.textContent = '';
        return;
    }

    if (countEl) countEl.textContent = `${data.queue.length} song${data.queue.length > 1 ? 's' : ''}`;

    container.innerHTML = data.queue.map(item => `
        <div class="flex items-center gap-2 bg-white/[0.03] rounded-lg px-3 py-2 group">
            <span class="text-[11px] font-mono text-white/20 w-8 shrink-0">#${String(item.song_number).padStart(4, '0')}</span>
            <div class="flex-1 min-w-0">
                <p class="text-[13px] font-medium text-white/80 truncate leading-tight">${escapeHtml(item.title)}</p>
                <p class="text-[11px] text-white/40 truncate leading-tight">${escapeHtml(item.artist)}</p>
            </div>
            <form action="/queue/${item.id}" method="POST" class="js-ajax opacity-0 group-hover:opacity-100 transition-opacity shrink-0" novalidate>
                <input type="hidden" name="_token" value="${getCSRFToken()}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="text-white/20 hover:text-red-400 transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </form>
        </div>
    `).join('');
}

// ── Event handlers ──

function handleSearchInput() {
    clearTimeout(searchDebounce);
    searchDebounce = setTimeout(() => {
        fetchSongList();
    }, 250);
}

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

    ajaxPost(action, body, (data, status) => {
        if (form.id === 'add-song-form') {
            form.reset();
        }
        afterAction();
    });
}

function queueSong(songNumber, callback) {
    ajaxPost('/queue/add', {
        _token: getCSRFToken(),
        song_number: String(parseInt(songNumber, 10)),
        _redirect: 'player.index',
    }, (data, status) => {
        if (callback && data?.message) callback();
        afterAction();
    });
}

function handleQueueButton(e) {

  


    const btn = e.target.closest('[data-queue-song], [data-quick-queue]');

  

    if (!btn) return;
    e.preventDefault();

    let songNumber;
    let isQuickQueue = btn.hasAttribute('data-quick-queue');

    if (isQuickQueue) {
        const input = document.getElementById('quick-queue-input');
        songNumber = input?.value;

        if (!songNumber) {
            showToast('Please enter a song number.', 'error');
            return;
        }
        queueSong(songNumber, () => { input.value = ''; });
    } else {
        songNumber = btn.dataset.queueSong;
        queueSong(songNumber);
    }
}

function handleDeleteButton(e) {
    const btn = e.target.closest('[data-delete-song]');
    if (!btn) return;
    e.preventDefault();

    const songId = btn.dataset.deleteSong;
    const title = btn.dataset.deleteTitle;

    if (!confirm(`Delete "${title}"?`)) return;

    ajaxPost(`/songs/${songId}`, {
        _token: getCSRFToken(),
        _method: 'DELETE',
    }, () => afterAction());
}

// ── Import JSON Modal ──

function openImportModal() {
    const overlay = document.getElementById('importModalOverlay');
    const content = document.getElementById('importModalContent');
    if (!overlay || !content) return;
    overlay.classList.remove('pointer-events-none', 'opacity-0');
    requestAnimationFrame(() => content.classList.remove('scale-90'));
}

function closeImportModal() {
    const overlay = document.getElementById('importModalOverlay');
    const content = document.getElementById('importModalContent');
    if (!overlay || !content) return;
    overlay.classList.add('opacity-0');
    content.classList.add('scale-90');
    setTimeout(() => overlay.classList.add('pointer-events-none'), 300);
}

function toggleImportPanel() {
    const panel = document.getElementById('import-panel');
    const chevron = document.getElementById('import-chevron');
    if (!panel || !chevron) return;
    panel.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
}

function handleImportFile(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
        const textarea = document.getElementById('json-import-textarea');
        if (textarea) textarea.value = ev.target.result;
    };
    reader.readAsText(file);
}

function handleImportClick() {
    const textarea = document.getElementById('json-import-textarea');
    if (!textarea || !textarea.value.trim()) {
        showToast('Paste JSON or upload a .json file first.', 'error');
        return;
    }

    let json;
    try {
        json = JSON.parse(textarea.value);
    } catch {
        showToast('Invalid JSON format.', 'error');
        return;
    }

    if (!Array.isArray(json) || json.length === 0) {
        showToast('JSON must be a non-empty array.', 'error');
        return;
    }

    ajaxPost('/songs/import-json', { songs: json }, () => {
        textarea.value = '';
        afterAction();
    });
}

// ── Mic Effects ──

function initMicControls() {
    const toggleBtn = document.getElementById('btn-mic-toggle');
    const themesBtn = document.getElementById('btn-mic-themes');
    const popover = document.getElementById('mic-themes-popover');

    toggleBtn?.addEventListener('click', async function () {
        if (window.MicEffects.isActive()) {
            window.MicEffects.toggle();
            this.textContent = 'OFF';
            this.classList.remove('bg-emerald-500/20', 'text-emerald-400');
            this.classList.add('bg-white/5', 'text-white/40');
        } else {
            const ok = await window.MicEffects.toggle();
            this.textContent = ok ? 'ON' : 'FAIL';
            if (ok) {
                this.classList.remove('bg-white/5', 'text-white/40');
                this.classList.add('bg-emerald-500/20', 'text-emerald-400');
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
                o.classList.remove('text-cyan-400', 'bg-white/5');
            });
            this.classList.add('text-cyan-400', 'bg-white/5');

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

function initEventListeners() {
    document.getElementById('btn-stop')?.addEventListener('click', function () {
        stopVideo();
        ajaxPost('/queue/next', { _token: getCSRFToken() }, () => afterAction());
    });

    document.getElementById('btn-speed')?.addEventListener('click', function () {
        const currentSpeed = parseFloat(this.dataset.speed);
        const newSpeed = currentSpeed === 1 ? 2 : 1;
        this.dataset.speed = newSpeed;
        this.textContent = newSpeed + 'x';
        setSpeed(newSpeed);
    });

    document.getElementById('btn-open-import')?.addEventListener('click', openImportModal);
    document.getElementById('btn-close-import')?.addEventListener('click', closeImportModal);
    document.getElementById('importModalOverlay')?.addEventListener('click', function (e) {
        if (e.target === this) closeImportModal();
    });
    document.getElementById('btn-toggle-import')?.addEventListener('click', toggleImportPanel);
    document.getElementById('json-import-file')?.addEventListener('change', handleImportFile);
    document.getElementById('btn-import-json')?.addEventListener('click', handleImportClick);

    document.getElementById('song-search')?.addEventListener('input', handleSearchInput);

    document.addEventListener('submit', handleAjaxSubmit);

    document.addEventListener('click', handleQueueButton);
    document.addEventListener('click', handleDeleteButton);
}

document.addEventListener('DOMContentLoaded', function () {
    loadYouTubeAPI();

    initEventListeners();
    initMicControls();

    pollNowPlaying();
    fetchSongList();

    pollInterval = setInterval(pollNowPlaying, 3000);
});
