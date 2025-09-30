<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    // Implemented resources
    Route::resource('posts', PostController::class);
    Route::resource('pages', PageController::class);
    Route::resource('events', EventController::class);
    Route::resource('programs', ProgramController::class);
    Route::resource('complaints', ComplaintController::class)->only(['index','update']);
    // Other routes will be enabled later as features are implemented
});
