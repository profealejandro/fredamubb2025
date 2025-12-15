<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\EvamuniController;
use App\Http\Controllers\FormularioController;
use App\Http\Controllers\GestionarformController;
use App\Http\Controllers\ListarformController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MunicipalidadController;
use App\Http\Controllers\TrabajadorController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('/municipalidad', MunicipalidadController::class);
Route::resource('/usuario', TrabajadorController::class);

Route::resource('admin/usuarios', UserController::class)->names('admin.usuarios');

Route::resource('/evamuni', EvamuniController::class);

Route::resource('/evaresul', FormularioController::class);

Route::post('/guardar-resultados', [EvamuniController::class, 'guardar']);

Route::get('/buscar-resultados', [FormularioController::class, 'buscarPuntajePorCodigo']);

Route::resource('/gestionarformulario', GestionarformController::class);

Route::post('/crear-formulario', [GestionarformController::class, 'guardarFormulario']);

