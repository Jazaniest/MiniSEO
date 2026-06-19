<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\QRCodeController;
use App\Http\Livewire\Admin\AthleteManager;
use App\Http\Livewire\Admin\CategoryManager;
use App\Http\Livewire\Admin\DivisionManager;
use App\Http\Livewire\Admin\EventManager;
use App\Http\Livewire\Admin\TargetManager;
use App\Http\Livewire\Leaderboard\RealtimeLeaderboard;
use App\Http\Livewire\Scoring\TargetScoring;
use App\Http\Livewire\Viewer\LiveDisplay;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Home redirect
Route::get('/', fn() => redirect()->route('ranking'));

// QR Code
Route::get('/qr/{targetNumber}', [QRCodeController::class, 'generate'])->name('qr.generate');

// Admin (auth + role:admin)
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/events', EventManager::class)->name('admin.events');
    Route::get('/divisions', DivisionManager::class)->name('admin.divisions');
    Route::get('/categories', CategoryManager::class)->name('admin.categories');
    Route::get('/athletes', AthleteManager::class)->name('admin.athletes');
    Route::get('/targets', TargetManager::class)->name('admin.targets');
    Route::get('/export/pdf/{event}', [ExportController::class, 'exportPdf'])->name('admin.export.pdf');
    Route::get('/export/excel/{event}', [ExportController::class, 'exportExcel'])->name('admin.export.excel');
});

// Scoring (auth required)
Route::get('/score/target/{targetNumber}', TargetScoring::class)
    ->middleware(['auth'])
    ->name('score.target');

// Public / Viewer
Route::get('/ranking', RealtimeLeaderboard::class)->name('ranking');
Route::get('/live', LiveDisplay::class)->name('live');
