<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AterroController;

Route::get('/', function () {
    return view('welcome');
});

// Rota GET para exibir o formulário
Route::get('/tonelagem', function () {
    return view('view_tonelagem');
});

// Rota POST para realizar o cálculo
Route::post('/calc_tonelagem', [AterroController::class, 'calculosCaminhao'])->name('calc_tonelagem');