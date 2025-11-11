<?php

use App\Http\Controllers\ContactoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //return view('welcome');
    return redirect('/contacto');
});

/*Route::get('/usuario', function () {
    return view('admin.usuario.listar');
});*/

Route::get('/usuario',[UsuarioController::class, "index"]);
Route::get('/usuario/crear',[UsuarioController::class, "create"]);
Route::post('/usuario',[UsuarioController::class, "store"]);
Route::get('/usuario/{id}',[UsuarioController::class, "show"]);
Route::get('/usuario/{id}/edit',[UsuarioController::class, "edit"]);
Route::put('/usuario/{id}',[UsuarioController::class, "update"]);
Route::delete('/usuario/{id}',[UsuarioController::class, "destroy"]);

Route::resource("contacto", ContactoController::class)->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
