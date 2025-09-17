<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\MarcaController;
use App\Http\Controllers\Api\ProdutoController;
use App\Http\Controllers\Api\SubCategoriaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rotas públicas (sem autenticação)
Route::get('/marcas', [MarcaController::class, 'index'])->name('marcas.index');
Route::get('/marcas/{marca}', [MarcaController::class, 'show'])->name('marcas.show');
// Route::get('/marcas/create', [MarcaController::class, 'create'])->name('marcas.create');
Route::post('/marcas', [MarcaController::class, 'store'])->name('marcas.store');
Route::get('marcas/{marca}/edit', [MarcaController::class, 'edit'])->name('marcas.edit');
Route::put('marcas/{marca}', [MarcaController::class, 'update'])->name('marcas.update');
Route::delete('/marcas/{marca}', [MarcaController::class, 'destroy'])->name('marcas.destroy');

// Rotas públicas (sem autenticação)
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
// Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
Route::get('categorias/{categoria}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
Route::put('categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');


// Rotas públicas (sem autenticação)
Route::get('/subcategorias', [SubCategoriaController::class, 'index'])->name('subcategorias.index');
Route::get('/subcategorias/{subcategoria}', [SubCategoriaController::class, 'show'])->name('subcategorias.show');
// Route::get('/subcategorias/create', [SubCategoriaController::class, 'create'])->name('subcategorias.create');
Route::post('/subcategorias', [SubCategoriaController::class, 'store'])->name('subcategorias.store');
Route::get('subcategorias/{subcategoria}/edit', [SubCategoriaController::class, 'edit'])->name('subcategorias.edit');
Route::put('subcategorias/{subcategoria}', [SubCategoriaController::class, 'update'])->name('subcategorias.update');
Route::delete('/subcategorias/{subcategoria}', [SubCategoriaController::class, 'destroy'])->name('subcategorias.destroy');


// Rotas públicas (sem autenticação)
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/{produto}', [ProdutoController::class, 'show'])->name('produtos.show');
// Route::get('/produtos/create', [ProdutoController::class, 'create'])->name('produtos.create');
Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
Route::get('produtos/{produto}/edit', [ProdutoController::class, 'edit'])->name('produtos.edit');
Route::put('produtos/{produto}', [ProdutoController::class, 'update'])->name('produtos.update');
Route::delete('/produtos/{produto}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');






// Rotas protegidas (com autenticação Sanctum)
Route::group(['middleware' => ['auth:sanctum']], function () {

});
