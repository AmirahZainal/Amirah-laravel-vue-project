<?php

use App\Http\Controllers\Indexcontroller;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return inertia('Index/Index');
});

Route::get ('/', [Indexcontroller::class, 'index']);
Route::get ('/hello', [Indexcontroller::class, 'show']);

Route::resource('listing', ListingController::class);