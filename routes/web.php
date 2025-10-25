<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResolutionController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return redirect()->route('resolutions.index');
});

Route::resource('resolutions', ResolutionController::class);
Route::resource('categories', CategoryController::class);
