<?php

use App\Http\Controllers\QueueController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\YouTubeController;
use Illuminate\Support\Facades\Route;

// Landing
Route::get('/', [RoomController::class, 'landing'])->name('rooms.landing');
Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
Route::post('/rooms/join', [RoomController::class, 'join'])->name('rooms.join');

// Room (short URL for QR)
Route::get('/r/{room:code}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/r/{room:code}/now-playing', [RoomController::class, 'nowPlaying'])->name('rooms.now-playing');
Route::post('/r/{room:code}/queue/add', [QueueController::class, 'add'])->name('rooms.queue.add');
Route::post('/r/{room:code}/queue/next', [QueueController::class, 'next'])->name('rooms.queue.next');
Route::delete('/r/{room:code}/queue/{queueItem}', [QueueController::class, 'remove'])->name('rooms.queue.remove');

// YouTube search
Route::get('/api/youtube/search', [YouTubeController::class, 'search'])->name('youtube.search');

// Scoring
Route::post('/r/{room:code}/queue/{queueItem}/rate', [QueueController::class, 'rate'])->name('rooms.queue.rate');
Route::get('/r/{room:code}/leaderboard', [RoomController::class, 'leaderboard'])->name('rooms.leaderboard');
Route::post('/r/{room:code}/close', [RoomController::class, 'close'])->name('rooms.close');

// Popular songs
Route::get('/api/popular-songs', [YouTubeController::class, 'popular'])->name('youtube.popular');

// Pages
Route::view('/features', 'rooms.features')->name('features');
Route::view('/faq', 'rooms.faq')->name('faq');
Route::get('/support', [RoomController::class, 'support'])->name('support');
Route::post('/support', [RoomController::class, 'supportSubmit'])->name('support.submit');


