<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\MarcaController;
use App\Http\Controllers\Api\ProdutoController;
use App\Http\Controllers\Api\SubCategoriaController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

// Rotas protegidas (com autenticação Sanctum)
Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');


    Route::get('/marcas', [MarcaController::class, 'index'])->name('marcas.index');
    Route::get('/marcas/{marca}', [MarcaController::class, 'show'])->name('marcas.show');
    Route::post('/marcas', [MarcaController::class, 'store'])->name('marcas.store');
    Route::get('marcas/{marca}/edit', [MarcaController::class, 'edit'])->name('marcas.edit');
    Route::put('marcas/{marca}', [MarcaController::class, 'update'])->name('marcas.update');
    Route::delete('/marcas/{marca}', [MarcaController::class, 'destroy'])->name('marcas.destroy');

    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::get('categorias/{categoria}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
    Route::put('categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');

    Route::get('/subcategorias', [SubCategoriaController::class, 'index'])->name('subcategorias.index');
    Route::get('/subcategorias/{subcategoria}', [SubCategoriaController::class, 'show'])->name('subcategorias.show');
    Route::post('/subcategorias', [SubCategoriaController::class, 'store'])->name('subcategorias.store');
    Route::get('subcategorias/{subcategoria}/edit', [SubCategoriaController::class, 'edit'])->name('subcategorias.edit');
    Route::put('subcategorias/{subcategoria}', [SubCategoriaController::class, 'update'])->name('subcategorias.update');
    Route::delete('/subcategorias/{subcategoria}', [SubCategoriaController::class, 'destroy'])->name('subcategorias.destroy');

    Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
    Route::get('/produtos/{produto}', [ProdutoController::class, 'show'])->name('produtos.show');
    Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
    Route::get('produtos/{produto}/edit', [ProdutoController::class, 'edit'])->name('produtos.edit');
    Route::put('produtos/{produto}', [ProdutoController::class, 'update'])->name('produtos.update');
    Route::delete('/produtos/{produto}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');

});
