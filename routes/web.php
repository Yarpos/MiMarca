<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordRecoveryController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ReservacionController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\TipoProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Middleware\SetAuditUserContext;

Route::get('/', fn() => view('home'))->name('home');

Route::get('/catalogo', [CatalogoController::class, 'index'])
    ->name('catalogo.index');

Route::get('/catalogo/{producto}', [CatalogoController::class, 'show'])
    ->name('catalogo.show');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/registro', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/recuperar-contrasena', [PasswordRecoveryController::class, 'requestForm'])
        ->name('password.recovery.request');

    Route::post('/recuperar-contrasena', [PasswordRecoveryController::class, 'sendCode'])
        ->middleware('throttle:3,1');

    Route::get('/recuperar-contrasena/verificar', [PasswordRecoveryController::class, 'verifyForm'])
        ->name('password.recovery.verify');

    Route::post('/recuperar-contrasena/verificar', [PasswordRecoveryController::class, 'verifyCode'])
        ->middleware('throttle:10,1');

    Route::get('/recuperar-contrasena/nueva', [PasswordRecoveryController::class, 'resetForm'])
        ->name('password.recovery.reset');

    Route::post('/recuperar-contrasena/nueva', [PasswordRecoveryController::class, 'resetPassword']);
});

Route::middleware(['auth', SetAuditUserContext::class])->group(function () {

    Route::get('/mi-cuenta', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::put('/mi-cuenta', [AuthController::class, 'updateProfile'])
        ->name('profile.update');

    Route::get('/reservaciones', [ReservacionController::class, 'index'])
        ->name('reservaciones.index');

    Route::get('/reservaciones/crear', [ReservacionController::class, 'create'])
        ->name('reservaciones.create');

    Route::post('/reservaciones', [ReservacionController::class, 'store'])
        ->name('reservaciones.store');

    Route::get('/reservaciones/{reservacion}', [ReservacionController::class, 'show'])
        ->name('reservaciones.show');

    Route::post('/reservaciones/{reservacion}/cancelar', [ReservacionController::class, 'cancel'])
        ->name('reservaciones.cancel');

    /*
    |--------------------------------------------------------------------------
    | Pagos PayPal
    |--------------------------------------------------------------------------
    */

    Route::get('/reservaciones/{reservacion}/pagar', [PagoController::class, 'checkout'])
        ->name('pagos.checkout');

    Route::post('/reservaciones/{reservacion}/pagar/paypal', [PagoController::class, 'iniciar'])
        ->name('pagos.paypal.iniciar');

    Route::get('/paypal/retorno', [PagoController::class, 'retorno'])
        ->name('pagos.paypal.return');

    Route::get('/reservaciones/{reservacion}/pago/cancelado', [PagoController::class, 'cancelar'])
        ->name('pagos.paypal.cancel');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Panel de empleado
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:empleado', SetAuditUserContext::class])
    ->prefix('empleado')
    ->name('empleado.')
    ->group(function () {

        Route::get('/', [EmpleadoController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/reservaciones', [EmpleadoController::class, 'index'])
            ->name('reservaciones.index');

        Route::get('/ingresos', [EmpleadoController::class, 'ingresos'])
            ->name('ingresos.index');

        Route::resource('clientes', ClienteController::class)->only(['index', 'show']);

        Route::patch('/clientes/{cliente}', [ClienteController::class, 'update'])
            ->name('clientes.update');

        Route::resource('productos', ProductoController::class)->except(['show']);

        Route::get('/categorias', [TipoProductoController::class, 'index'])
            ->name('categorias.index');

        Route::post('/categorias', [TipoProductoController::class, 'store'])
            ->name('categorias.store');

        Route::patch('/categorias/{categoria}', [TipoProductoController::class, 'update'])
            ->name('categorias.update');

        Route::get('/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');

        Route::get('/auditoria', [AuditoriaController::class, 'index'])
            ->name('auditoria.index');

        Route::get('/reservaciones/{reservacion}', [EmpleadoController::class, 'show'])
            ->name('reservaciones.show');

        Route::post('/reservaciones/{reservacion}/aprobar', [EmpleadoController::class, 'aprobar'])
            ->name('reservaciones.aprobar');

        Route::post('/reservaciones/{reservacion}/rechazar', [EmpleadoController::class, 'rechazar'])
            ->name('reservaciones.rechazar');
    });
