<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg">
    <img alt="Laraoke" src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400">
  </picture>
</p>

<h1 align="center">Laraoke — Karaoke Queue & Player</h1>

<p align="center">
  A single-screen public karaoke application built on Laravel.
  Queue songs by number, play YouTube videos, and score performances.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel" alt="Laravel 13">
  <img src="https://img.shields.io/badge/SQLite-003B57?logo=sqlite" alt="SQLite">
  <img src="https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?logo=tailwindcss" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/license-MIT-blue" alt="MIT License">
</p>

---

## About

Laraoke is a web-based karaoke system designed for bars, parties, or home use. It uses the **YouTube IFrame Player API** to play songs, an auto-numbered song library, and a live queue that automatically advances to the next performance.

## Features

- **Song Library** — Auto-generated 4-digit song numbers (`0001`, `0002`, ...), searchable, deletable
- **YouTube Playback** — Play, stop, skip, and 2x speed via the YouTube IFrame API
- **Live Queue** — Add songs by number; auto-advances when the current song ends; polls every 3 seconds
- **Performance Scoring** — Slide-in modal with a 50–100 rating slider after each song
- **JSON Import** — Bulk-import songs from a JSON file
- **Dark UI** — Glassmorphism cards, cyan/pink accent gradient, mobile-responsive with bottom navigation
- **3-Column Layout** — Song list (left), player (center), queue + add-song form (right)

## Tech Stack

| Layer       | Technology                        |
|-------------|-----------------------------------|
| Backend     | PHP 8.3, Laravel 13               |
| Database    | SQLite                            |
| Frontend    | Blade, Tailwind CSS 4, vanilla JS |
| Build       | Vite + `@tailwindcss/vite`        |
| Media       | YouTube IFrame Player API         |

## Requirements

- PHP ^8.3 (with SQLite, PDO, BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, Tokenizer, XML)
- Composer
- Node.js & npm
- SQLite (bundled with PHP)

## Quick Start (Local Development)

```bash
git clone <repo-url>
cd karaoke-app

# Install PHP & Node dependencies, copy .env, generate key, run migrations, build assets
composer run setup

# Start dev servers (Laravel, queue worker, logs, Vite)
composer run dev
```

The app will be available at `http://localhost:8000`.

### Step by Step

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate

npm install
npm run build
```

## Production Deployment

### Standard Deployment

```bash
git clone <repo-url> /var/www/karaoke
cd /var/www/karaoke

composer install --no-dev --optimize-autoloader

cp .env.example .env
# Edit .env: set APP_ENV=production, APP_DEBUG=false, APP_URL=https://yourdomain.com
php artisan key:generate
php artisan migrate --force

npm ci
npm run build

chmod -R 775 storage bootstrap/cache database
```

### Web Server

Point your web server (Nginx / Apache / Caddy) to the `public/` directory.

**Nginx example:**

```nginx
server {
    listen 443 ssl;
    server_name karaoke.example.com;

    root /var/www/karaoke/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Queue Worker

The queue processes song transitions. Run it as a daemon (supervisor recommended):

```bash
php artisan queue:work --queue=default --sleep=3 --tries=3
```

**Supervisor config** (`/etc/supervisor/conf.d/laraoke-queue.conf`):

```ini
[program:laraoke-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/karaoke/artisan queue:work --queue=default --sleep=3 --tries=3 --timeout=0
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/karaoke/storage/logs/queue-worker.log
```

## Usage

### Adding Songs
- Navigate to `/songs/create` and fill in the title, artist, and YouTube URL
- Or use the inline "Add Song" form on the right column of the player page
- Bulk-import via JSON at `/songs` (use the import button)

### Queuing a Song
- Type a song number in the **Quick Queue** box (right column) and press **Queue**
- The song appears in the "Up Next" list

### Playing Songs
- Songs auto-advance when the current one ends
- Controls: **⏹ Stop** (pause + reset), **⏭ Next** (skip), **2x** (double speed)

### Scoring
- When a YouTube video ends, a **score modal** slides up
- Rate the performance from 50–100 and submit

### Song Number Lookup
- Songs display as `0001`, `0002`, etc., but queue lookup accepts the raw integer (`1`, not `0001`)

## Project Structure

```
karaoke-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── PlayerController.php    # Main player page & now-playing JSON
│   │   ├── QueueController.php     # Queue add, next, complete, remove
│   │   └── SongController.php      # Song CRUD, search, JSON import
│   └── Models/
│       ├── Song.php                # Auto-incrementing song_number
│       └── QueueItem.php           # Queue state machine (waiting→playing→completed)
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       ├── layouts/app.blade.php   # Dark-themed shell
│       ├── player/index.blade.php  # 3-column main page
│       ├── songs/                  # Song library & create form
│       └── partials/               # Reusable Blade components
├── routes/
│   └── web.php
├── public/                         # Web server root
└── ai/                             # Architecture & state docs
```

## Routes

| Method   | URI                   | Action                        |
|----------|-----------------------|-------------------------------|
| GET      | `/`                   | Main player page              |
| GET      | `/player/now-playing` | JSON: current + queue state   |
| GET      | `/songs`              | Song list with search         |
| GET      | `/songs/create`       | Add song form                 |
| POST     | `/songs`              | Store new song                |
| POST     | `/songs/import-json`  | Bulk import from JSON         |
| DELETE   | `/songs/{song}`       | Delete a song                 |
| POST     | `/queue/add`          | Add song to queue by number   |
| POST     | `/queue/next`         | Skip to next song             |
| DELETE   | `/queue/{queueItem}`  | Remove from queue             |

## Screenshots

*(Add screenshots here after deployment)*

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
