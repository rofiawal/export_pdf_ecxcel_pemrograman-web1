<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaApi;
use App\Http\Controllers\AuthController;

Route::name('api.')->group(function () {
    Route::apiResource('mahasiswa', MahasiswaApi::class);
});
