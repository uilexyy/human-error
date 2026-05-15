<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ErrorCategoryController;
use App\Http\Controllers\HumanErrorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return to_route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('error-categories', ErrorCategoryController::class)->except(['show'])->parameters([
    'error-categories' => 'errorCategory',
]);
Route::resource('human-errors', HumanErrorController::class);
Route::resource('units', UnitController::class)->except(['show']);

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/export', [ReportController::class, 'export'])->name('export');
});
