<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/inspire', function () {
    Artisan::call('inspire');
    $output = trim(Artisan::output());

    return response()->json(['message' => $output]);
});
