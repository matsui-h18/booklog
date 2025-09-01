<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;

/**
 * ログイン認証とホーム
 */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/home', [AuthController::class, 'home']);
Route::get('/logout', [AuthController::class, 'logout']);


// Route::get('/post',[CommentController::class,'post']);
Route::post('/postcheck',[CommentController::class,'postcheck']);

Route::get('/bookIndex',[BookController::class,'index']);
Route::post('/bookSave',[BookController::class,'save'])->name('bookSave');
Route::put('/books/{id}', [BookController::class, 'update'])->name('bookUpdate');
Route::get('/bookCheck',[BookController::class,'bookCheck'])->name('bookCheck');

Route::get('/books', [BookController::class, 'bookShow']);
Route::get('/books/{id}', [BookController::class, 'bookDetail']);

Route::get('/post', function () {
    return view('post');
});
