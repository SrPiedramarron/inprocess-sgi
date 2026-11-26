<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CapacitacionController;
use App\Http\Controllers\CasoController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\FirmaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ObjetivoController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'inicio']);
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/olvide', [PasswordController::class, 'olvide']);
Route::post('/olvide', [PasswordController::class, 'enviar'])->middleware('throttle:5,1');
Route::get('/restablecer/{token}', [PasswordController::class, 'formulario']);
Route::post('/restablecer', [PasswordController::class, 'guardar'])->middleware('throttle:10,1');

// Encuesta de satisfacción: enlace público para los clientes
Route::get('/encuesta', [EncuestaController::class, 'publico']);
Route::post('/encuesta', [EncuestaController::class, 'enviarPublico'])->middleware('throttle:10,1');
Route::get('/encuesta/gracias', [EncuestaController::class, 'gracias']);

Route::middleware(['auth', 'clave'])->group(function () {
    Route::get('/cuenta', [CuentaController::class, 'index']);
    Route::post('/cuenta/clave', [CuentaController::class, 'cambiarClave']);
    Route::get('/inicio', [InicioController::class, 'index']);
    Route::get('/archivos/{adjunto}', [EncuestaController::class, 'adjunto'])->whereNumber('adjunto');

    Route::middleware('rol:admin')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index']);
        Route::get('/usuarios/nuevo', [UsuarioController::class, 'crear']);
        Route::post('/usuarios', [UsuarioController::class, 'guardar']);
        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'editar']);
        Route::post('/usuarios/{usuario}', [UsuarioController::class, 'actualizar']);
        Route::post('/usuarios/{usuario}/activo', [UsuarioController::class, 'alternar']);
        Route::post('/usuarios/{usuario}/enlace', [UsuarioController::class, 'enlace']);
    });

    // Documentos y matrices: todos consultan; gestiona admin / gestor del sistema
    Route::get('/documentos', [DocumentoController::class, 'index']);
    Route::get('/matrices', [DocumentoController::class, 'index']);
    Route::get('/documentos/version/{version}/descargar', [DocumentoController::class, 'descargar'])->whereNumber('version');
    Route::middleware('rol:calidad')->group(function () {
        Route::get('/documentos/nuevo', [DocumentoController::class, 'crear']);
        Route::post('/documentos', [DocumentoController::class, 'guardar']);
        Route::post('/documentos/{documento}', [DocumentoController::class, 'actualizar']);
        Route::post('/documentos/{documento}/vigencia', [DocumentoController::class, 'vigencia']);
        Route::post('/documentos/{documento}/version', [DocumentoController::class, 'version']);
    });
    Route::get('/documentos/{documento}', [DocumentoController::class, 'mostrar'])->whereNumber('documento');

    // Capacitaciones
    Route::get('/capacitaciones', [CapacitacionController::class, 'index']);
    Route::middleware('rol:calidad')->group(function () {
        Route::get('/capacitaciones/nueva', [CapacitacionController::class, 'crear']);
        Route::post('/capacitaciones', [CapacitacionController::class, 'guardar']);
    });
    Route::get('/capacitaciones/{capacitacion}', [CapacitacionController::class, 'mostrar'])->whereNumber('capacitacion');

    // Firmas virtuales
    Route::get('/firmas', [FirmaController::class, 'index']);
    Route::middleware('rol:calidad')->group(function () {
        Route::get('/firmas/nueva', [FirmaController::class, 'crear']);
        Route::post('/firmas', [FirmaController::class, 'guardar']);
    });
    Route::get('/firmas/{firma}', [FirmaController::class, 'mostrar'])->whereNumber('firma');
    Route::post('/firmas/{firma}/firmar', [FirmaController::class, 'firmar'])->whereNumber('firma')->middleware('rol:colaborador', 'throttle:20,1');
    Route::get('/firmas/{firma}/archivo', [FirmaController::class, 'archivo'])->whereNumber('firma');
    Route::get('/firmas/{firma}/constancia', [FirmaController::class, 'constancia'])->whereNumber('firma');

    // Objetivos
    Route::get('/objetivos', [ObjetivoController::class, 'index']);
    Route::middleware('rol:calidad')->group(function () {
        Route::get('/objetivos/nuevo', [ObjetivoController::class, 'crear']);
        Route::post('/objetivos', [ObjetivoController::class, 'guardar']);
        Route::get('/objetivos/{objetivo}/editar', [ObjetivoController::class, 'editar']);
        Route::post('/objetivos/{objetivo}', [ObjetivoController::class, 'actualizar']);
    });
    Route::get('/objetivos/{objetivo}', [ObjetivoController::class, 'mostrar'])->whereNumber('objetivo');
    Route::post('/objetivos/{objetivo}/medir', [ObjetivoController::class, 'medir'])->whereNumber('objetivo');

    // Trabajos no conformes y quejas
    foreach (['tnc' => 'tnc', 'quejas' => 'queja'] as $ruta => $tipo) {
        Route::prefix($ruta)->group(function () {
            Route::get('/', [CasoController::class, 'index']);
            Route::middleware('rol:colaborador')->group(function () {
                Route::get('/nuevo', [CasoController::class, 'crear']);
                Route::post('/', [CasoController::class, 'guardar']);
                Route::post('/{caso}/tratar', [CasoController::class, 'tratar'])->whereNumber('caso');
                Route::post('/{caso}/seguimiento', [CasoController::class, 'seguimiento'])->whereNumber('caso');
            });
            Route::get('/{caso}', [CasoController::class, 'mostrar'])->whereNumber('caso');
        });
    }

    // Encuestas recibidas
    Route::get('/encuestas', [EncuestaController::class, 'index']);
    Route::middleware('rol:colaborador')->group(function () {
        Route::get('/encuestas/nueva', [EncuestaController::class, 'crear']);
        Route::post('/encuestas', [EncuestaController::class, 'guardar']);
    });
    Route::get('/encuestas/{encuesta}', [EncuestaController::class, 'mostrar'])->whereNumber('encuesta');
});
