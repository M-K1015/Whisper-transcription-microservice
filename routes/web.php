<?php

use App\Http\Controllers\TranscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(TranscriptionController::class)->group(function () {
    Route::get('/transcribe', 'create')->name('transcription.create');
    Route::post('/transcribe', 'store')->name('transcription.store');
});
