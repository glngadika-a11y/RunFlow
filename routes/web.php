<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\ClientMessagesController;
use App\Http\Controllers\Client\EventController as ClientEventController;
use App\Http\Controllers\Client\LlmController;
use App\Http\Controllers\EO\EODashboardController;
use App\Http\Controllers\EO\EOMessagesController;
use App\Http\Controllers\EO\CsvUploadController;
use App\Http\Controllers\EO\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Redirect ke dashboard sesuai role
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// ─── Client Routes ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:Client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');

    // Events
    Route::get('/events', [ClientEventController::class, 'index'])->name('events');
    Route::get('/events/create', [ClientEventController::class, 'create'])->name('events.create');
    Route::post('/events', [ClientEventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [ClientDashboardController::class, 'showEvent'])->name('event.show');

    // AI Chat
    Route::post('/events/{event}/chat', [LlmController::class, 'chat'])->name('event.chat');

    // Messages
    Route::get('/messages', [ClientMessagesController::class, 'index'])->name('messages');
    Route::post('/events/{event}/messages', [MessageController::class, 'store'])->name('event.message');
});

// ─── EO Routes ────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:EO'])->prefix('eo')->name('eo.')->group(function () {
    Route::get('/dashboard', [EODashboardController::class, 'index'])->name('dashboard');

    // Manajemen Event (antrean, filter, approve/reject)
    Route::get('/manage-events', [EODashboardController::class, 'manageEvents'])->name('manage-events');
    Route::patch('/events/{event}/status', [EODashboardController::class, 'updateEventStatus'])->name('event.status');
    Route::get('/events/{event}', [EODashboardController::class, 'showEvent'])->name('event.show');
    Route::post('/events/{event}/messages', [MessageController::class, 'store'])->name('event.message');
    Route::patch('/progress/{progress}', [EODashboardController::class, 'updateProgress'])->name('progress.update');
    Route::post('/events/{event}/progress', [EODashboardController::class, 'addProgress'])->name('progress.add');

    // Data Peserta (CSV)
    Route::get('/data-peserta', [EODashboardController::class, 'dataPeserta'])->name('data-peserta');
    Route::get('/events/{event}/upload-csv', [CsvUploadController::class, 'showForm'])->name('csv.form');
    Route::post('/events/{event}/upload-csv', [CsvUploadController::class, 'upload'])->name('csv.upload');

    // Pesan Klien
    Route::get('/messages', [EOMessagesController::class, 'index'])->name('messages');

    // Daftar Pengguna (warisan Admin)
    Route::get('/users', [UserManagementController::class, 'index'])->name('users');
    Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
});
