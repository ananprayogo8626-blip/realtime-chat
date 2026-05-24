<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('chat.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('chat.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Profile routes (dibutuhkan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chat routes
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/private/{user}', [ChatController::class, 'privateChat'])->name('chat.private');
    Route::get('/chat/{room}/messages', [MessageController::class, 'fetch'])->name('messages.fetch');
    Route::get('/chat/{room}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/room/create', [ChatController::class, 'createRoom'])->name('chat.create');
    Route::post('/chat/{room}/messages', [MessageController::class, 'store'])->name('messages.store');

    // Hapus pesan
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
});

require __DIR__.'/auth.php';