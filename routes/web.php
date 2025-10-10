<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExpedienteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('home');
});

// Rutas de autenticación
Auth::routes();

// Dashboard / Home
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Rutas protegidas por auth
Route::middleware(['auth'])->group(function () {
    Route::get('users', function () {
        if(auth()->user()->role !== 'admin'){
            abort(403);
        }
        // Puedes llamar al controlador aquí
        return app()->call([App\Http\Controllers\UserController::class, 'index']);
    })->name('users.index');

    Route::get('users/create', function () {
        if(auth()->user()->role !== 'admin'){
            abort(403);
        }
        return app()->call([App\Http\Controllers\UserController::class, 'create']);
    })->name('users.create');

    Route::post('users', [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

    // Expedientes (clientes y admin)
    Route::resource('expedientes', App\Http\Controllers\ExpedienteController::class);
});