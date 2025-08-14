<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\ScraperController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    return view('welcome');
});

/***
 * CONFIGURACION APIS - ALEGRA - EXITO - FALABELLA
*/
Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
Route::post('/configuracion-store', [ConfiguracionController::class, 'store'])->name('configuracion.store');
Route::get('/configuracion-edit-{id}', [ConfiguracionController::class, 'edit'])->name('configuracion.edit');
Route::patch('/configuracion-update-{id}', [ConfiguracionController::class, 'update'])->name('configuracion.update');

/***
 * EXITO - FALABELLA
*/
Route::get('/get-alegra', [ProductoController::class, 'postItems'])->name('items.alegra');
Route::get('/obt-items', [ProductoController::class, 'obtenerItems'])->name('items.obt');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::post('/exportar', [ProductoController::class, 'exportar'])->name('exportar');
Route::get('/save-productos', [ProductoController::class, 'saveProductos'])->name('save.productos');
Route::get('/get-productos', [ProductoController::class, 'getProductosSession'])->name('get.productos');

/*********
 * WEBSCRAPING
*/
Route::get('/scrap', [ScraperController::class, 'index'])->name('scrap.index');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
