<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BorrowingController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PatronController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Public\RoomCatalogController;
use Illuminate\Support\Facades\Route;

// W1: Public Website (No Authentication)
Route::get('/', [RoomCatalogController::class, 'index'])->name('public.rooms.index');
Route::get('/ruangan/{room}', [RoomCatalogController::class, 'show'])->name('public.rooms.show');

// W2: Admin Panel
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest:admin')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth:admin', 'scope_building'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('rooms', RoomController::class)->except(['show']);
        Route::resource('patrons', PatronController::class)->except(['show']);

        Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
        Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
        Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
        Route::get('/borrowings/{borrowingId}', [BorrowingController::class, 'show'])->name('borrowings.show');
        Route::patch('/borrowings/{borrowing}/details/{detail}/validate', [BorrowingController::class, 'validateDetail'])
            ->name('borrowings.validate');
        Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');

        Route::middleware('super_admin')->group(function (): void {
            Route::resource('buildings', BuildingController::class)->except(['show']);
            Route::resource('admins', AdminController::class)->except(['show']);
        });
    });
});