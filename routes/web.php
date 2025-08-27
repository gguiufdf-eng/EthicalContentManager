<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index']);
Route::post('/generate-reply', [DashboardController::class, 'generateReply']);
Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
