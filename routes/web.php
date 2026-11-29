<?php

use App\Http\Controllers\GastoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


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

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Ruta para enviar reporte mensual por correo
    Route::post('/gastos/enviar-reporte', [GastoController::class, 'enviarReporteMensual'])
        ->name('gastos.enviar-reporte');
    Route::get('/gastos/descargar-pdf', [GastoController::class, 'descargarPdfMensual'])
    ->name('gastos.descargar-pdf');
    // Rutas CRUD de Gastos protegidas por autenticación
    Route::resource('gastos', GastoController::class);
});

require __DIR__.'/auth.php';
