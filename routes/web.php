<?php

use Illuminate\Foundation\Providers\FoundationServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

//? RUTAS DE CATEGORIAS

Route::get('/categories' , [CategoryController::class , 'index'])->name('categorias.index');

Route::get('/categories/create' , [CategoryController::class , 'create'])->name('category.create');

Route::post('/categories' , [CategoryController::class , 'stores'])->name('categorias.store');

Route::get('/ categories/{category}' , [CategoryController::class, 'show'])->name('category.s');

<Route::get('/categories/{category}/edit' , [CategoryController::class , edit])->('category.edit');

Route::put('/categories/{category}' , [CategoryController::class , update])->('category.update');

Route::delete('/categories{categiry}' , [CategoryController::class , destroy])->('category.destroy')

//? RUTAS DE CATEGORIAS

Route::get('/category' , [CategoryController::class , 'index'])->name('categorias.index');

Route::get('/category' , [CategoryController::class , 'create'])->name('categorias.create');

Route::get('/categories' , [CategoryController::class , 'stores'])->name('categorias.store');

Route::get('/category' , [CategoryController::class , 'show'])->name('categorias.show');

Route::post('/category' , [CategoryController::class , 'edit'])->name('categorias.edit');

Route::get('/category' , [CategoryController::class , destroy])->name('categorias.destroy');

Route::delete('/category' , [CategoryController::class , update])->name('categorias.destroy')

Route::middleware ([auth])->group(functions ()) Middleware [auth] not found
