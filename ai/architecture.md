# Karaoke App — Architecture

## Project Overview
A single-screen public karaoke application built on Laravel 13 with pure Blade templating and Tailwind CSS 4. Users can queue songs by number, play YouTube videos with playback controls, and score performances from 50–100.

## Tech Stack
| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.3, Laravel 13.8 |
| Database | SQLite |
| Frontend | Blade + Tailwind CSS 4 + vanilla JS |
| Build | Vite + @tailwindcss/vite |
| Media | YouTube IFrame Player API |

## Directory Structure
```
karaoke-app/
├── ai/
│   ├── architecture.md         # This file
│   └── current-state.md        # Live progress tracker
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── SongController.php
│   │       ├── QueueController.php
│   │       └── PlayerController.php
│   └── Models/
│       ├── Song.php
│       └── QueueItem.php
├── database/
│   └── migrations/
│       ├── xxxx_create_songs_table.php
│       └── xxxx_create_queue_items_table.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── player/
│       │   └── index.blade.php
│       ├── songs/
│       │   ├── index.blade.php
│       │   └── create.blade.php
│       └── partials/
│           ├── player-controls.blade.php
│           ├── queue-list.blade.php
│           └── score-modal.blade.php
├── routes/
│   └── web.php
```

## Database Schema

### songs
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint, auto-increment | PRIMARY KEY |
| song_number | integer, auto-increment | UNIQUE, NOT NULL |
| title | string(255) | NOT NULL |
| artist | string(255) | NOT NULL |
| youtube_url | string(255) | NOT NULL |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

**Indexes:** UNIQUE on `song_number`

### queue_items
| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint, auto-increment | PRIMARY KEY |
| song_id | bigint | FOREIGN KEY → songs.id, NOT NULL |
| status | string(20) | DEFAULT 'waiting' (waiting/playing/completed/skipped) |
| position | integer | NOT NULL |
| score | integer, nullable | CHECK (score >= 50 AND score <= 100) |
| created_at | timestamp | nullable |
| updated_at | timestamp | nullable |

**Indexes:** FK on `song_id`, INDEX on `status`+`position`

## Data Flow
```
┌─────────────┐     ┌──────────────┐     ┌─────────────┐
│  Create Song │────→│  Songs Table  │────→│  Song List   │
│  (form)      │     │  (alphabetical)│     │  (UI table)  │
└─────────────┘     └──────┬───────┘     └─────────────┘
                           │
                           │ enter song_number
                           ▼
                    ┌──────────────┐
                    │ Queue Add    │
                    │ (POST /queue)│
                    └──────┬───────┘
                           │
                           ▼
                    ┌──────────────┐     ┌─────────────────┐
                    │ Queue Items  │────→│  Auto-Advance    │
                    │ (waiting)    │     │  (next playing)  │
                    └──────┬───────┘     └────────┬────────┘
                           │                      │
                           ▼                      ▼
                    ┌──────────────┐     ┌─────────────────┐
                    │ YouTube      │     │  Score Modal     │
                    │ Player       │     │  (50-100)        │
                    │ (controls)   │     │  → POST /complete│
                    └──────────────┘     └─────────────────┘
```

- **Song creation**: Admin fills form → validates YouTube URL → saves with auto song_number
- **Queuing**: User enters song_number → creates queue_item(status=waiting, position=last+1)
- **Auto-play**: JS polls `/player/now-playing` every 3s. If no song is playing and queue has waiting items → activate next as `playing`
- **Song end**: YouTube video ends → score modal slides up → user scores 50-100 → POST /queue/complete → next song auto-plays
- **Controls**: Stop (pause + reset), Next (skip current), 2x Speed (setPlaybackRate(2))

## Route Map
| Method | URI | Controller@action | Description |
|--------|-----|-------------------|-------------|
| GET | `/` | PlayerController@index | Main player page |
| GET | `/player/now-playing` | PlayerController@nowPlaying | JSON: current playing + queue |
| GET | `/songs` | SongController@index | Song list with search |
| GET | `/songs/create` | SongController@create | Add song form |
| POST | `/songs` | SongController@store | Store new song |
| POST | `/queue/add` | QueueController@add | Add song to queue by number |
| POST | `/queue/next` | QueueController@next | Skip to next song |
| POST | `/queue/complete` | QueueController@complete | Mark done + submit score |
| DELETE | `/queue/{id}` | QueueController@remove | Remove from queue |

## Component Architecture

### Controllers
- **SongController**: Standard resource controller. `index()` returns alphabetical list with search query support. `store()` validates YouTube URL format, extracts video ID.
- **QueueController**: Manages queue lifecycle. `add()` finds song by `song_number`, creates item at max(position)+1 with status `waiting`. `next()` marks current playing as `completed`, activates next `waiting`. `complete()` sets score and marks as `completed`.
- **PlayerController**: `index()` returns the main view with current player state. `nowPlaying()` returns JSON with currently playing song (if any) and queue count.

### Models
- **Song**: `$fillable = ['song_number', 'title', 'artist', 'youtube_url']`. Boot function increments `song_number` automatically. `scopeAlphabetical()` orders by title ASC. `hasMany(QueueItem)`.
- **QueueItem**: `$fillable = ['song_id', 'status', 'position', 'score']`. `belongsTo(Song)`. `scopeWaiting()`, `scopePlaying()`, `scopeCompleted()`. Boot function sets position.

### Views
- **layouts/app.blade.php**: Dark themed shell. Left sidebar navigation (Songs, Player), content area, bottom player bar. Tailwind CSS 4 with custom neon accent colors.
- **player/index.blade.php**: Two-column layout. Left: now-playing card + YouTube embed + controls (Stop, Next, 2x). Right: queue list.
- **songs/index.blade.php**: Search input at top. Table with columns: Song#, Title, Artist, Action (Queue button). Sorted alphabetically by title.
- **songs/create.blade.php**: Clean form card with title, artist, YouTube URL fields.
- **partials/player-controls.blade.php**: Stop ⏹, Next ⏭, 2x Speed buttons. Shows current song info.
- **partials/queue-list.blade.php**: Ordered list of queued songs with remove button.
- **partials/score-modal.blade.php**: Slide-in overlay with range input (50-100), submit button, current song info.

## JavaScript Architecture (app.js)
```
app.js
├── YouTube Player
│   ├── loadYouTubeAPI()
│   ├── onYouTubeIframeAPIReady()
│   ├── player.playVideoById(videoId)
│   ├── player.stopVideo()
│   ├── player.setPlaybackRate(2)
│   └── onPlayerStateChange() — detect ended → show score modal
├── Queue Polling
│   ├── pollNowPlaying() — every 3s
│   ├── updatePlayerUI(data) — update now-playing card
│   └── updateQueueUI(data) — update queue list
├── Score Modal
│   ├── showScoreModal(songId)
│   ├── submitScore(songId, score)
│   └── hideScoreModal()
└── Event Handlers
    ├── queue buttons → POST /queue/add
    ├── stop button → player.stopVideo()
    ├── next button → POST /queue/next
    └── speed button → player.setPlaybackRate(2)
```

## UI Design System
- **Theme**: Dark (#0a0a0a background, #1b1b18 surfaces)
- **Accent**: Cyan (#06b6d4) + Pink (#ec4899) gradient
- **Cards**: Glassmorphism (backdrop-blur, semi-transparent backgrounds)
- **Typography**: 'Instrument Sans', clean monospace for song numbers
- **Buttons**: Rounded-full with gradient fills
- **Animations**: Smooth transitions on queue changes, slide-up for score modal
