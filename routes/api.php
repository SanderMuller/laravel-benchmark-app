<?php

use App\Http\Controllers\TimelineController;
use App\Http\Controllers\TwitterImportController;
use Illuminate\Support\Facades\Route;

Route::get('/timeline', TimelineController::class);
Route::post('/twitter-import', TwitterImportController::class);
