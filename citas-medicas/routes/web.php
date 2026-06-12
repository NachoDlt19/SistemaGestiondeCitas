<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\MedicoDashboardController;
use App\Http\Controllers\PacienteDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('dashboard');
        }
        if (auth()->user()->role === 'medico') {
            return redirect()->route('medico.dashboard');
        }
        if (auth()->user()->role === 'paciente') {
            return redirect()->route('paciente.dashboard');
        }
    }

    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('medicos', MedicoController::class);
    Route::resource('pacientes', PacienteController::class);
    Route::resource('especialidades', EspecialidadController::class);
    Route::resource('citas', CitaController::class);
    Route::post('citas/{cita}/atender', [CitaController::class, 'atender'])->name('citas.atender');
    Route::post('citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');
    Route::resource('historiales', HistorialController::class);
    Route::resource('recetas', RecetaController::class);
    Route::get('recetas/{receta}/print', [RecetaController::class, 'print'])->name('recetas.print');
    Route::resource('facturas', FacturaController::class);
    Route::post('facturas/{factura}/pagar', [FacturaController::class, 'pagar'])->name('facturas.pagar');
});

Route::middleware(['auth', 'role:medico'])->group(function () {
    Route::get('/medico/dashboard', [MedicoDashboardController::class, 'index'])->name('medico.dashboard');
    // Medico-specific routes to manage citas and recetas
    Route::post('medico/citas/{cita}/atender', [CitaController::class, 'atender'])->name('medico.citas.atender');
    Route::post('medico/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('medico.citas.cancelar');
    Route::post('medico/citas/{cita}/pendiente', [CitaController::class, 'pendiente'])->name('medico.citas.pendiente');

    // Medico recetas routes
    Route::get('medico/receta-nueva', [RecetaController::class, 'selectCita'])->name('medico.receta.select-cita');
    Route::get('medico/receta-crear/{cita}', [RecetaController::class, 'createFromCita'])->name('medico.receta.crear');
    Route::get('medico/receta-generar/{cita}', [RecetaController::class, 'generateFromCita'])->name('medico.receta.generar');
    Route::post('medico/recetas', [RecetaController::class, 'store'])->name('medico.recetas.store');
    Route::get('medico/recetas/{receta}', [RecetaController::class, 'show'])->name('medico.recetas.show');
    Route::get('medico/recetas/{receta}/print', [RecetaController::class, 'print'])->name('medico.recetas.print');
});

Route::middleware(['auth', 'role:paciente'])->group(function () {
    Route::get('/paciente/dashboard', [PacienteDashboardController::class, 'index'])->name('paciente.dashboard');
});
