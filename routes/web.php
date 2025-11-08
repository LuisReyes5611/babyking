<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

// ========================
// Páginas de la tienda
// ========================
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/panales', [PaginaController::class, 'panales'])->name('panales');
Route::get('/biberones', [PaginaController::class, 'biberones'])->name('biberones');
Route::get('/juguetes', [PaginaController::class, 'juguetes'])->name('juguetes');
Route::get('/ropa', [PaginaController::class, 'ropa'])->name('ropa');
Route::get('/higiene', [PaginaController::class, 'higiene'])->name('higiene');

// ========================
// Rutas de registro
// ========================
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// ========================
// Rutas de login
// ========================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// ========================
// Rutas de usuarios (solo admin)
// ========================
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

// ========================
// Rutas de administración de productos (Admin)
// ========================
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');

    Route::get('/productos/create', [AdminController::class, 'create'])->name('admin.productos.create');
    Route::post('/productos', [AdminController::class, 'store'])->name('admin.productos.store');

    Route::get('/productos/{id}/edit', [AdminController::class, 'edit'])->name('admin.productos.edit');
    Route::put('/productos/{id}', [AdminController::class, 'update'])->name('admin.productos.update');

    Route::delete('/productos/{id}', [AdminController::class, 'destroy'])->name('admin.productos.destroy');

    // Ruta para incrementar stock de un producto
    Route::post('/productos/{id}/incrementar', [AdminController::class, 'incrementarStock'])->name('admin.productos.incrementar');
});

// ========================
// Ruta para usuario normal
// ========================
Route::get('/usuario', [PaginaController::class, 'usuario'])->name('usuario'); // Vista para usuarios normales


Route::get('/producto/{id}', [PaginaController::class, 'verProducto'])->name('producto.ver');

// Ruta para ver un producto individual
Route::get('/producto/{id}', [PaginaController::class, 'verProducto'])->name('producto.ver');

use App\Http\Controllers\CarritoController;

Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
