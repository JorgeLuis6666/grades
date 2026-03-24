<?php

use Illuminate\Support\Facades\Route;
// Importamos los controladores para que Laravel sepa dónde buscarlos
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return view('welcome');
});



Route::resource('subjects', SubjectController::class);
Route::resource('activities', ActivityController::class);
