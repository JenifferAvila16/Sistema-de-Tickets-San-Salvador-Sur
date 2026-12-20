<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
Route::get('/usuarios', [AuthController::class, 'listarUsuarios'])->name('usuarios.index');
Route::post('/usuarios/{id}/estado', [AuthController::class, 'cambiarEstadoUsuario'])->name('usuarios.estado');
// Rutas de Mi Perfil
Route::get('/mi-perfil', [AuthController::class, 'showPerfil'])->name('perfil.show');
Route::put('/mi-perfil', [AuthController::class, 'updatePerfil'])->name('perfil.update');


// Rutas exclusivas para Administrador (Gestión de Usuarios)
Route::prefix('usuarios')->group(function () {
    Route::get('/', [AuthController::class, 'indexUsuarios'])->name('usuarios.index');
    Route::post('/', [AuthController::class, 'storeUsuario'])->name('usuarios.store');
    Route::put('/{id}', [AuthController::class, 'updateUsuario'])->name('usuarios.update');
    Route::post('/{id}/estado', [AuthController::class, 'toggleEstadoUsuario'])->name('usuarios.estado');
});




// recuperación de contraseña
Route::get('/olvide-password', [AuthController::class, 'showOlvidePassword'])->name('password.request');
Route::post('/olvide-password', [AuthController::class, 'enviarEnlacePassword'])->name('password.email');
Route::get('/restablecer-password/{token}', [AuthController::class, 'showRestablecerPassword'])->name('password.reset');
Route::post('/restablecer-password', [AuthController::class, 'actualizarPassword'])->name('password.update');



Route::get('/', function () {
    if (!session('usuario_id')) {
        return redirect('/login');
    }

    return view('crear_ticket');
});

Route::post('/guardar-tickets', [TicketController::class, 'store'])->name('tickets.store');

Route::get('/panel', [TicketController::class, 'index'])->name('tickets.index');

Route::post('/tickets/{id}/actualizar-estado', [TicketController::class, 'actualizarEstado'])->name('tickets.estado');


Route::get('/ticket/{id}', [TicketController::class, 'show'])->name('tickets.show');

Route::get('/dashboard', [TicketController::class, 'dashboard'])->name('tickets.dashboard');
