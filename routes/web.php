<?php

use App\Http\Controllers\TelegramGroupController;
use App\Http\Controllers\SnapshotController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes - Telegram Group Finder
Route::get('/', [TelegramGroupController::class, 'index'])->name('home');
Route::get('/groups', [TelegramGroupController::class, 'index'])->name('groups.index');
Route::get('/groups/{group}', [TelegramGroupController::class, 'show'])->name('groups.show');
Route::get('/search', [TelegramGroupController::class, 'search'])->name('groups.search');

// Public snapshot routes
Route::get('/snapshots', [SnapshotController::class, 'index'])->name('snapshots.index');
Route::get('/snapshots/{snapshot}', [SnapshotController::class, 'show'])->name('snapshots.show');

// Authentication routes
Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Telegram Group management routes
    Route::get('/groups/create', [TelegramGroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [TelegramGroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}/edit', [TelegramGroupController::class, 'edit'])->name('groups.edit');
    Route::put('/groups/{group}', [TelegramGroupController::class, 'update'])->name('groups.update');
    Route::delete('/groups/{group}', [TelegramGroupController::class, 'destroy'])->name('groups.destroy');
    Route::post('/groups/{group}/sync', [TelegramGroupController::class, 'sync'])->name('groups.sync');
    Route::post('/groups/{group}/toggle-active', [TelegramGroupController::class, 'toggleActive'])->name('groups.toggle-active');

    // Snapshot management routes
    Route::get('/groups/{group}/snapshots/create', [SnapshotController::class, 'create'])->name('snapshots.create');
    Route::post('/groups/{group}/snapshots', [SnapshotController::class, 'store'])->name('snapshots.store');
    Route::post('/snapshots/{snapshot}/verify', [SnapshotController::class, 'verify'])->name('snapshots.verify');
    Route::get('/snapshots/{snapshot}/download', [SnapshotController::class, 'download'])->name('snapshots.download');
    Route::get('/groups/{group}/history', [SnapshotController::class, 'history'])->name('snapshots.history');
    Route::get('/snapshots/compare', [SnapshotController::class, 'compare'])->name('snapshots.compare');
});

require __DIR__.'/auth.php';