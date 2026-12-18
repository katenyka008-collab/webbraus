<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\StatisticsController as AdminStatisticsController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('items', [ItemController::class, 'index'])->name('items.index');
Route::get('items/{item}', [ItemController::class, 'show'])->name('items.show');

Route::middleware(['auth'])->group(function () {
    Route::redirect('dashboard', '/account')->name('dashboard');
    Route::get('account', [AccountController::class, 'edit'])->name('account');

    Route::post('items/{item}/application', [ApplicationController::class, 'store'])->name('items.apply');
    Route::delete('items/{item}/application', [ApplicationController::class, 'destroy'])->name('items.cancel');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('items', [AdminItemController::class, 'index'])->name('items.index');
        Route::get('items/create', [AdminItemController::class, 'create'])->name('items.create');
        Route::post('items', [AdminItemController::class, 'store'])->name('items.store');
        Route::get('items/{item}/edit', [AdminItemController::class, 'edit'])->name('items.edit');
        Route::put('items/{item}', [AdminItemController::class, 'update'])->name('items.update');
        Route::delete('items/{item}', [AdminItemController::class, 'destroy'])->name('items.destroy');
        Route::get('items/{item}/applications', [AdminItemController::class, 'applications'])->name('items.applications');

        Route::get('statistics', [AdminStatisticsController::class, 'index'])->name('statistics');
    });

require __DIR__.'/settings.php';
