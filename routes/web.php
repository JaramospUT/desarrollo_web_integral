<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\HijoController;

//route instancia una ruta
//luego se le pasa el tipo de peticiòn (GET POST PUT DELETE)
// A DONDE VA A APUNTAR / QUE ES LO QUE VA A HACER

Route::get('/', [WelcomeController::class, 'inicio']);
Route::get('/heredar', [HijoController::class, 'inicio']);
