<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\EjemplarController;
use App\Http\Controllers\UsuarioController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('libros', [libroController::class,'index'])->name('api.v1.libros.index');
Route::post('libros', [libroController::class,'store'])->name('api.v1.libros.store');
Route::get('libros/{libro}', [libroController::class,'show'])->name('api.v1.libros.show');
Route::put('libros/{libro}',[libroController::class,'update'])->name('api.v1.libro.update');
Route::delete('libros/{libro}',[libroController::class,'destroy'])->name('api.v1.libro.destroy');

Route::get('ejemplares', [EjemplarController::class,'index'])->name('api.v1.ejemplares.index');
Route::post('ejemplares', [EjemplarController::class,'store'])->name('api.v1.ejemplares.store');
Route::get('ejemplares/{ejemplar}', [EjemplarController::class,'show'])->name('api.v1.ejemplares.show');
Route::put('ejemplares/{ejemplar}',[EjemplarController::class,'update'])->name('api.v1.ejemplar.update');
Route::delete('ejemplares/{ejemplar}',[EjemplarController::class,'destroy'])->name('api.v1.ejemplar.destroy');

Route::get('usuarios', [UsuarioController::class,'index'])->name('api.v1.usuarios.index');
Route::post('usuarios', [UsuarioController::class,'store'])->name('api.v1.usuarios.store');
Route::get('usuarios/{usuario}', [UsuarioController::class,'show'])->name('api.v1.usuarios.show');
Route::put('usuarios/{usuario}',[UsuarioController::class,'update'])->name('api.v1.usuario.update');
Route::delete('usuarios/{usuario}',[UsuarioController::class,'destroy'])->name('api.v1.usuario.destroy');