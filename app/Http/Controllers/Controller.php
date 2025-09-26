<?php

namespace App\Http\Controllers;

abstract class Controller
{
route::post('jogadores',[JogadorController::class, 'store']);
Route::get('jogadores', [JogadorController::class, 'index']);
Route::put('jogadores', [JogadorController::class, 'update']);
Route::delete('jogadores/{id}', [JogadorController::class, 'delete']);
Route::get('jogadores/{id}', [JogadorController::class, 'show']);
}
