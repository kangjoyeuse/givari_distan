<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\ProgramController;
use App\Http\Controllers\PublicSite\AboutController;
use App\Http\Controllers\PublicSite\PostController;
use App\Http\Controllers\PublicSite\EventController;
use App\Http\Controllers\PublicSite\NewsController;
use App\Http\Controllers\PublicSite\PublicEventController;
use App\Http\Controllers\Public\ComplaintController;

// Public routes (no auth required)
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/program-bantuan', [ProgramController::class, 'index'])->name('public.programs');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('public.about');

// News & Articles routes
Route::get('/berita-artikel', [NewsController::class, 'index'])->name('public.news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('public.news.show');

// Events routes
Route::get('/kegiatan', [PublicEventController::class, 'index'])->name('public.events.index');
Route::get('/kegiatan/{slug}', [PublicEventController::class, 'show'])->name('public.events.show');

// Complaints routes
Route::get('/pengaduan', [ComplaintController::class, 'create'])->name('public.complaints.create');
Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('public.complaints.store');

// Redirect the generic dashboard to the Admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
