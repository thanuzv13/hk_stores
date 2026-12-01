<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;

// 1. Guest & Public Routes (Access to homepage only)
Route::get('/', [SongController::class, 'home'])->name('home');

// 2. Auth Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Approved User Routes (Require Login AND Admin Approval)
Route::middleware(['auth', 'approved'])->group(function () {
    // Songs
    Route::get('/songs', [SongController::class, 'index'])->name('songs.index');
    Route::get('/songs/{slug}', [SongController::class, 'show'])->name('songs.show');
    Route::get('/songs/{slug}/download', [SongController::class, 'downloadTxt'])->name('songs.download');
    Route::get('/songs/{slug}/print', [SongController::class, 'printLyrics'])->name('songs.print');
    Route::get('/audio-stream/{path}', [SongController::class, 'streamAudio'])->where('path', '.*')->name('audio.stream');

    // Shared Playlists
    Route::get('/playlists/shared/{token}', [PlaylistController::class, 'showShared'])->name('playlists.shared');

    // Authors
    Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
    Route::get('/authors/{slug}', [AuthorController::class, 'show'])->name('authors.show');

    // Contact form store
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    // Playlists
    Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlists.index');
    Route::get('/playlists/{id}', [PlaylistController::class, 'show'])->name('playlists.show');
    Route::post('/playlists', [PlaylistController::class, 'store'])->name('playlists.store');
    Route::get('/playlists/{id}/edit', [PlaylistController::class, 'edit'])->name('playlists.edit');
    Route::put('/playlists/{id}', [PlaylistController::class, 'update'])->name('playlists.update');
    Route::delete('/playlists/{id}', [PlaylistController::class, 'destroy'])->name('playlists.destroy');
    Route::post('/playlists/add-song', [PlaylistController::class, 'addSong'])->name('playlists.add-song');
    Route::delete('/playlists/{playlistId}/remove-song/{songId}', [PlaylistController::class, 'removeSong'])->name('playlists.remove-song');

    // Admin Panel (Protected by inline Admin checks inside controller)
    // Song Management CRUD
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/songs/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/songs', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/songs/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/songs/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/songs/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

    // Author Management CRUD
    Route::get('/admin/authors', [AdminController::class, 'authorsIndex'])->name('admin.authors.index');
    Route::get('/admin/authors/create', [AdminController::class, 'authorCreate'])->name('admin.authors.create');
    Route::post('/admin/authors', [AdminController::class, 'authorStore'])->name('admin.authors.store');
    Route::get('/admin/authors/{id}/edit', [AdminController::class, 'authorEdit'])->name('admin.authors.edit');
    Route::put('/admin/authors/{id}', [AdminController::class, 'authorUpdate'])->name('admin.authors.update');
    Route::delete('/admin/authors/{id}', [AdminController::class, 'authorDestroy'])->name('admin.authors.destroy');

    // User Management CRUD (Admin Only)
    Route::get('/admin/users', [AdminController::class, 'usersIndex'])->name('admin.users.index');
    Route::post('/admin/users/{id}/approve', [AdminController::class, 'userApprove'])->name('admin.users.approve');
    Route::post('/admin/users/{id}/disapprove', [AdminController::class, 'userDisapprove'])->name('admin.users.disapprove');
});
