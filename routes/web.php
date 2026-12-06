<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Páginas públicas
|--------------------------------------------------------------------------
*/

Route::view('/', 'pages.home')->name('home');
Route::view('/quienes-somos', 'pages.quienes-somos')->name('quienes-somos');
Route::view('/mision-vision', 'pages.mision-vision')->name('mision-vision');
Route::view('/ubicacion', 'pages.ubicacion')->name('ubicacion');
Route::view('/contacto', 'pages.contacto')->name('contacto');

/*
|--------------------------------------------------------------------------
| Solo invitados
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');

    Route::get('/registro', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/registro', [RegisterController::class, 'register'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Verificación OTP
|--------------------------------------------------------------------------
*/

Route::get('/verificar-otp', [OtpVerificationController::class, 'show'])
    ->name('otp.show');

Route::post('/verificar-otp', [OtpVerificationController::class, 'verify'])
    ->middleware('throttle:5,1')
    ->name('otp.verify');

/*
|--------------------------------------------------------------------------
| Usuarios autenticados
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'redirect'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Dashboard de administrador
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/administrador/dashboard',
        [DashboardController::class, 'administrador']
    )
        ->middleware('role:administrador')
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Dashboard de cliente
    |--------------------------------------------------------------------------
    */

    Route::get('/cliente/dashboard', [DashboardController::class, 'cliente'])
        ->middleware('role:cliente')
        ->name('cliente.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Catálogo de cliente
    |--------------------------------------------------------------------------
    */

    Route::get('/catalogo', [CatalogoController::class, 'index'])
        ->middleware('role:cliente')
        ->name('catalogo.index');

    /*
    |--------------------------------------------------------------------------
    | Dashboard de empleado
    |--------------------------------------------------------------------------
    */

    Route::get('/empleado/dashboard', [DashboardController::class, 'empleado'])
        ->middleware('role:empleado')
        ->name('empleado.dashboard');

    /*
    |--------------------------------------------------------------------------
    | CRUD de usuarios: gerente y administrador
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:gerente,administrador')->group(function () {
        Route::resource('usuarios', UserController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Productos
    |--------------------------------------------------------------------------
    */

    Route::resource('productos', ProductoController::class);

    /*
    |--------------------------------------------------------------------------
    | Administración de imágenes de productos
    |--------------------------------------------------------------------------
    */

    Route::delete(
        '/productos/{producto}/imagenes/{imagen}',
        [ProductoController::class, 'destroyImagen']
    )->name('productos.imagenes.destroy');

    Route::put(
        '/productos/{producto}/imagenes/{imagen}/principal',
        [ProductoController::class, 'principalImagen']
    )->name('productos.imagenes.principal');

    /*
    |--------------------------------------------------------------------------
    | Categorías
    |--------------------------------------------------------------------------
    */

    Route::resource('categorias', CategoriaController::class);

    /*
    |--------------------------------------------------------------------------
    | Ventas
    |--------------------------------------------------------------------------
    */

    // Validación de venta por gerente o administrador.
    Route::post(
        '/ventas/{venta}/validar',
        [VentaController::class, 'validar']
    )->name('ventas.validar');

    // Carga y descarga privada de comprobantes de pago.
    Route::post(
        '/ventas/{venta}/comprobante',
        [\App\Http\Controllers\ComprobantePagoController::class, 'store']
    )->name('ventas.comprobante.store');

    Route::get(
        '/ventas/{venta}/comprobante',
        [\App\Http\Controllers\ComprobantePagoController::class, 'download']
    )->name('ventas.comprobante.download');

    Route::resource('ventas', VentaController::class);

    /*
    |--------------------------------------------------------------------------
    | Dashboard de gerente
    |--------------------------------------------------------------------------
    */

    Route::get('/gerente/dashboard', [DashboardController::class, 'gerente'])
        ->middleware('role:gerente')
        ->name('gerente.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Carrito y pedidos del cliente
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:cliente')->group(function () {
        Route::get('/carrito', [CarritoController::class, 'index'])
            ->name('carrito.index');

        Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])
            ->name('carrito.agregar');

        Route::put('/carrito/actualizar/{producto}', [CarritoController::class, 'actualizar'])
            ->name('carrito.actualizar');

        Route::delete('/carrito/eliminar/{producto}', [CarritoController::class, 'eliminar'])
            ->name('carrito.eliminar');

        Route::post('/carrito/checkout', [CarritoController::class, 'checkout'])
            ->name('carrito.checkout');

        Route::get('/pedidos', [CarritoController::class, 'pedidos'])
            ->name('pedidos.index');
    });


});