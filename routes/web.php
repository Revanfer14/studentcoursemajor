<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');

Route::get('/students/{id}', [PageController::class, 'show'])->name('studentdetail');

Route::get('/majors', [PageController::class, 'indexMajors'])->name('allMajors');

Route::get('/majors/{id}', [PageController::class, 'showMajors'])->name('majorsdetail');

Route::get('/search', [PageController::class, 'search'])->name('bysearch');