<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\SuperadminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/books', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);
Route::put('/books/{id}', [BookController::class, 'update']);
Route::delete('/books/{id}', [BookController::class, 'destroy']);

// Route::get('/users', [SuperadminController::class, 'index']);
// Route::put('/users/{id}/role', [SuperadminController::class, 'updateRole']);
// Route::delete('/users/{id}', [SuperadminController::class, 'destroy']);

Route::middleware('superadmin')->group(function () {
    Route::get('/users', [SuperadminController::class, 'index']);
    Route::put('/users/{id}/role', [SuperadminController::class, 'updateRole']);
    Route::delete('/users/{id}', [SuperadminController::class, 'destroy']);
});

Route::middleware('admin')->group(function () {
    Route::get('/libraries', [AdminController::class, 'index']);
    Route::get('/libraries/{id}', [AdminController::class, 'viewLibrary']);
});
