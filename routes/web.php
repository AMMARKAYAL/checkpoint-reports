<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

Route::get('/', fn() => redirect()->route('reports.index'));

// Dashboard (مطلوب للـ layout/navigation.blade.php)
Route::get('/dashboard', function () {
    return redirect()->route('reports.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // التقارير
    Route::resource('reports', ReportController::class);

    // PDF مفرد
    Route::get('reports/{report}/pdf', [ReportController::class, 'exportPdf'])
        ->name('reports.pdf');

    // PDF ملخص (للأدمن فقط)
    Route::get('reports-summary/pdf', [ReportController::class, 'exportAllPdf'])
        ->middleware('role:admin')
        ->name('reports.summary.pdf');

    // إدارة المستخدمين (للأدمن فقط)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
    Route::get('/reports/summary/print', [ReportController::class, 'printSummary'])->name('reports.printSummary');

    });

require __DIR__.'/auth.php';