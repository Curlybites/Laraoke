<?php

use App\Http\Controllers\PlayerController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PlayerController::class, 'index'])->name('player.index');
Route::get('/player/now-playing', [PlayerController::class, 'nowPlaying'])->name('player.now-playing');

Route::get('/songs', [SongController::class, 'index'])->name('songs.index');
Route::get('/songs/search', [SongController::class, 'search'])->name('songs.search');
Route::get('/songs/create', [SongController::class, 'create'])->name('songs.create');
Route::post('/songs', [SongController::class, 'store'])->name('songs.store');
Route::post('/songs/import-json', [SongController::class, 'importJson'])->name('songs.import-json');
Route::delete('/songs/{song}', [SongController::class, 'destroy'])->name('songs.destroy');

Route::post('/queue/add', [QueueController::class, 'add'])->name('queue.add');
Route::post('/queue/next', [QueueController::class, 'next'])->name('queue.next');
Route::delete('/queue/{queueItem}', [QueueController::class, 'remove'])->name('queue.remove');
