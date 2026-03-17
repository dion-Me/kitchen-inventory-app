<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ingredients', [App\Http\Controllers\IngredientController::class, 'index']);

Route::get('/ingredients/create', [App\Http\Controllers\IngredientController::class, 'create']);
Route::post('/ingredients', [App\Http\Controllers\IngredientController::class, 'store']);

Route::get('/ingredients/{id}/edit', [App\Http\Controllers\IngredientController::class, 'edit']);
Route::post('/ingredients/{id}', [App\Http\Controllers\IngredientController::class, 'update']);

Route::post('/ingredients/{id}/delete', [App\Http\Controllers\IngredientController::class, 'destroy']);

//
Route::get('/stock-in', [App\Http\Controllers\StockController::class, 'create']);
Route::post('/stock-in', [App\Http\Controllers\StockController::class, 'store']);

Route::get('/stock-out', [App\Http\Controllers\StockController::class, 'outForm']);
Route::post('/stock-out', [App\Http\Controllers\StockController::class, 'outStore']);

//
Route::get('/menus', [App\Http\Controllers\MenuController::class, 'index']);
Route::get('/menus/create', [App\Http\Controllers\MenuController::class, 'create']);
Route::post('/menus', [App\Http\Controllers\MenuController::class, 'store']);
Route::get('/menus/{id}/edit', [App\Http\Controllers\MenuController::class, 'edit']);
Route::post('/menus/{id}', [App\Http\Controllers\MenuController::class, 'update']);
Route::post('/menus/{id}/delete', [App\Http\Controllers\MenuController::class, 'destroy']);

//
Route::get('/recipes/{menu_id}', [App\Http\Controllers\RecipeController::class, 'index']);
Route::post('/recipes', [App\Http\Controllers\RecipeController::class, 'store']);

//
Route::get('/sales', [App\Http\Controllers\SaleController::class, 'create']);
Route::post('/sales', [App\Http\Controllers\SaleController::class, 'store']);

//
Route::get('/movements', [App\Http\Controllers\StockController::class, 'history']);