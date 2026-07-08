<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::resource('categories', CategoryController::class);

    Route::resource('books', BookController::class);

    Route::resource('members', MemberController::class);

    Route::resource('borrows', BorrowController::class);

    Route::put('/borrows/{borrow}/return',
        [BorrowController::class, 'returnBook'])
        ->name('borrows.return');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/reports/borrow', [ReportController::class, 'borrowReport'])
    ->name('reports.borrow');

    Route::get('/reports/borrow/pdf', [ReportController::class, 'borrowPdf'])
    ->name('reports.borrow.pdf');

    Route::get('/reports/borrow/excel', [ReportController::class, 'borrowExcel'])
    ->name('reports.borrow.excel');
    Route::get('/notifications', function () {

    $notifications = auth()->user()->notifications;

    return view('notifications.index', compact('notifications'));

})->middleware('auth')->name('notifications.index');
Route::post('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();

    request()->session()->regenerateToken();

    return redirect('/login');

})->name('logout');
});

require __DIR__.'/auth.php';