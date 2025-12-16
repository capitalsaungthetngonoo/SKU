<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MItemController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('items', MItemController::class);
// Route::resource('items', MItemController::class)->middleware('auth');
