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
    
    // Media Management
    Route::resource('media', MediaController::class)->except(['create', 'show', 'edit']);
    Route::get('media/{media}/download', [MediaController::class, 'download'])->name('media.download');
    Route::post('media/bulk-delete', [MediaController::class, 'bulkDelete'])->name('media.bulk-delete');
    
    // Complaints
    Route::resource('complaints', ComplaintController::class)->only(['index','update']);
    
    // User Management
    Route::resource('users', UserController::class);
    
    // Banner Management
    Route::resource('banners', BannerController::class);
    Route::post('banners/update-order', [BannerController::class, 'updateOrder'])->name('banners.update-order');
    Route::post('banners/{banner}/toggle-status', [BannerController::class, 'toggleStatus'])->name('banners.toggle-status');
    
    // Menu Builder
    Route::resource('menus', MenuController::class);
    Route::post('menus/{menu}/items', [MenuController::class, 'addItem'])->name('menus.add-item');
    Route::post('menu-items/{item}', [MenuController::class, 'updateItem'])->name('menus.update-item');
    Route::delete('menu-items/{item}', [MenuController::class, 'deleteItem'])->name('menus.delete-item');
    Route::post('menus/{menu}/update-order', [MenuController::class, 'updateOrder'])->name('menus.update-order');
    
    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});
