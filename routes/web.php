<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\MedicineHistoryController;
use App\Http\Controllers\PharmacistHistoryController;
use App\Http\Controllers\StockController;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/discrepancies', [AdminDashboardController::class, 'discrepancies'])->name('admin.discrepancies');
    Route::get('/admin/expired-medicines', [AdminDashboardController::class, 'expiredMedicines'])->name('admin.expired-medicines');
    Route::get('/admin/pharmacists/{pharmacist}', [PharmacistHistoryController::class, 'show'])->name('admin.pharmacist-history');
    Route::get('/admin/medicines/{medicine}/history', [MedicineHistoryController::class, 'show'])->name('admin.medicine-history');
    Route::post('/admin/medicines/{medicine}/attachments', [AttachmentController::class, 'store'])->name('attachments.store');
    Route::delete('/admin/attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');
    Route::get('/admin/medicines/{medicine}/attachments/{attachment}/download', [MedicineHistoryController::class, 'downloadAttachment'])->name('admin.attachment.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/medicines/{medicine}/confirm-delete', [MedicineController::class, 'confirmDelete'])->name('medicines.confirm-delete');

    Route::post('/medicines/{medicine}/stocks', [StockController::class, 'store'])->name('stocks.store');
    Route::get('/medicines/{medicine}/stocks/{stock}/edit', [StockController::class, 'edit'])->name('stocks.edit');
    Route::patch('/medicines/{medicine}/stocks/{stock}', [StockController::class, 'update'])->name('stocks.update');
    Route::delete('/medicines/{medicine}/stocks/{stock}', [StockController::class, 'destroy'])->name('stocks.destroy');

    Route::resource('medicines', MedicineController::class);
});
