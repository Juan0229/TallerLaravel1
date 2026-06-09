<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cuadratica/{a}/{b}/{c}',[OperacionesController::class, 'cuadratica']);
Route::get('/areaTriangulo/{base}/{altura}', [OperacionesController::class, 'areaTriangulo']);
Route::get('/areacirculo/{radio}', [OperacionesController::class, 'areaCirculo']);
Route::get('/factorial/{num}', [OperacionesController::class, 'factorial']);
Route::get('/primo/{num}', [OperacionesController::class, 'primo']);
Route::get('/amigos/{num1}/{num2}', [OperacionesController::class, 'amigos']);