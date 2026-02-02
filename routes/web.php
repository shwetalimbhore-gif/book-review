<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;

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


Route::get('/books/create', [BookController::class, 'create']);

Route::post('/books', [BookController::class, 'store']);


Route::get('/books/{book}/reviews/create', [ReviewController::class, 'create']);

Route::post('/books/{book}/reviews', [ReviewController::class, 'store']);

Route::get('/', function () {
    return view('welcome');
});

