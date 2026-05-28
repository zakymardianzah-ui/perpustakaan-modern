<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ProfileController;

// Root Route
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('member.dashboard');
    }
    return redirect()->route('login');
});

// Auth Routes
Route::get('login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Shared Auth Routes
Route::middleware('auth')->group(function () {
    Route::get('profile/password', [ProfileController::class, 'showPasswordForm'])->name('profile.password');
    Route::post('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
    Route::get('members/{member}/password', [MemberController::class, 'editPassword'])->name('members.password.edit');
    Route::patch('members/{member}/password', [MemberController::class, 'updatePassword'])->name('members.password.update');
    Route::resource('borrowings', BorrowingController::class);
});

// Member Routes
Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'member'])->name('member.dashboard');
    Route::get('catalog', [BookController::class, 'index'])->name('member.books');
    Route::post('borrow', [BorrowingController::class, 'directBorrow'])->name('member.borrow');
    Route::get('books/{book}/read', [BookController::class, 'read'])->name('member.books.read');
});
