<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TinTucController;
use App\Http\Controllers\Admin\TinTucController as AdminTinTucController;

// User Routes (Bài tập 02, 03, 05, 07)
Route::get('/', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/tin/{id}', [TinTucController::class, 'show'])->name('tin.show');

// Admin Routes (Bài tập 06)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminTinTucController::class, 'index']);
    Route::get('/tin-tuc', [AdminTinTucController::class, 'index'])->name('tin.index');
    Route::get('/tin-tuc/them', [AdminTinTucController::class, 'create'])->name('tin.create');
    Route::post('/tin-tuc/them', [AdminTinTucController::class, 'store'])->name('tin.store');
    Route::get('/tin-tuc/sua/{id}', [AdminTinTucController::class, 'edit'])->name('tin.edit');
    Route::put('/tin-tuc/sua/{id}', [AdminTinTucController::class, 'update'])->name('tin.update');
    Route::delete('/tin-tuc/xoa/{id}', [AdminTinTucController::class, 'destroy'])->name('tin.destroy');
});
