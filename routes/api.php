<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Ai\Facades\Ai;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test-ai', function () {
    // Menggunakan driver default (misal: gemini)
    $pertanyaan = 'Apa itu Laravel?';

    // Gunakan helper agent() secara langsung
    $response = agent()->prompt($pertanyaan);

    return response()->json([
        'jawaban' => (string) $response
    ]);
});