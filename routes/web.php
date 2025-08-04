<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ComparisonController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/compare/{subcategory:slug}', [ComparisonController::class, 'showSubcategory'])
    ->name('compare.subcategory');

Route::post('/compare/add', [ComparisonController::class, 'add'])->name('compare.add');
Route::post('/compare/remove', [ComparisonController::class, 'remove'])->name('compare.remove');
Route::post('/compare/clear', [ComparisonController::class, 'clear'])->name('compare.clear');

