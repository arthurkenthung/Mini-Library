<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\ProfileController;

// USER
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\BorrowingController as UserBorrowingController;

// ADMIN
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| AUTHENTICATED (SEMUA ROLE)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD REDIRECT
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PROFILE (ADMIN & USER)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| USER ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:user'])->group(function () {

    Route::get('/user/dashboard', [UserDashboardController::class, 'user'])
        ->name('user.dashboard');

    Route::get('/books', [UserBookController::class, 'index'])
        ->name('books.index');

    Route::get('/borrowings', [UserBorrowingController::class, 'index'])
        ->name('borrowings.index');

    Route::get('/borrowings/create', [UserBorrowingController::class, 'create'])
        ->name('borrowings.create');

    Route::post('/borrow', [UserBorrowingController::class, 'store'])
        ->name('borrowings.store');

    Route::post('/borrowings/{borrowing}/return', [UserBorrowingController::class, 'returnBook'])
        ->name('borrowings.return');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'admin'])
            ->name('dashboard');

        Route::resource('books', AdminBookController::class)
            ->except(['show']);
    });

require __DIR__.'/auth.php';
