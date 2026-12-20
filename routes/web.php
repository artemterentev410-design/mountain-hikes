<?php
use App\Http\Controllers\HikeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('hikes.index'));
Route::resource('hikes', HikeController::class);