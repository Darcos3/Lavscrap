<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\ScraperController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\ExportacionesController;
use App\Http\Controllers\UserController;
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
    return redirect()->to('/login');
});

Route::middleware('auth')->group(function () {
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
    Route::get('/importar', [ProductoController::class, 'importar'])->name('productos.importar');
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::post('/exportar', [ProductoController::class, 'exportar'])->name('exportar');
    Route::get('/save-productos', [ProductoController::class, 'saveProductos'])->name('save.productos');
    Route::get('/get-productos', [ProductoController::class, 'getProductosSession'])->name('get.productos');
    Route::get('/count-productos', [ProductoController::class, 'countProductos'])->name('count.productos');
    Route::get('/status-productos', [ProductoController::class, 'productStatus'])->name('status.productos');
    Route::get('/check-productos', [ProductoController::class, 'productCheck'])->name('check.productos');
    Route::get('/notyofer-productos', [ProductoController::class, 'notifyOffer'])->name('notyofer.productos');
    Route::get('/ver-productos-{id}', [ProductoController::class, 'view'])->name('ver.productos');
    Route::get('/crear-imagen-producto', [ProductoController::class, 'crearImage'])->name('crear.imagen.producto');
    Route::get('/img-producto-{id}', function() {
        return storage_path('storage/uploads/productos/'.id.'.png');
    });

    
    /* ====================================================================================================
    * EXPORTACIONES
    ====================================================================================================== */
    Route::get('/statusF', [ExportacionesController::class, 'statusF'])->name('status.F');
    Route::get('/statusE', [ExportacionesController::class, 'statusE'])->name('status.E');

    /* ====================================================================================================
    * WEBSCRAPPING
    ====================================================================================================== */
    Route::get('/scrap', [ScraperController::class, 'index'])->name('scrap.index');

    /* ====================================================================================================
    * BITACORA
    ====================================================================================================== */
    Route::get('bitacoras', [BitacoraController::class, 'index'])->name('bitacoras.index');
    Route::get('bitacora-ver-{id}', [BitacoraController::class, 'show'])->name('bitacora.ver');
    

    /* ====================================================================================================
    * ROLES
    ====================================================================================================== */
    Route::get('rol-ver-{id}', [RolController::class, 'show'])->name('roles.ver');
    Route::get('roles', [RolController::class, 'index'])->name('roles.index');

    /* ====================================================================================================
    * USUARIOS
    ====================================================================================================== */
    Route::get('usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('usuario-ver-{id}', [UserController::class, 'show'])->name('usuario.ver');
    Route::get('usuario-bitacora-{id}', [UserController::class, 'bitacoraUsuario'])->name('usuario.bitacora');
    Route::post('usuarios-crear', [UserController::class, 'store'])->name('usuarios.crear');
    Route::get('usuarios-status-{status}-{id}', [UserController::class, 'status'])->name('usuarios.status');


});

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

