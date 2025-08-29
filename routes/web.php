<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DbController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('login');
});

Route::post('/home',[DbController::class,'home']);

Route::post('/post',[CommentController::class,'post']);
Route::post('/postcheck',[CommentController::class,'postcheck']);

Route::get('/bookIndex',[BookController::class,'index']);
Route::post('/bookSave',[BookController::class,'save'])->name('bookSave');
Route::put('/books/{id}', [BookController::class, 'update'])->name('bookUpdate');
Route::get('/bookCheck',[BookController::class,'bookCheck'])->name('bookCheck');

Route::get('/books', [BookController::class, 'bookShow']);
Route::get('/books/{id}', [BookController::class, 'bookDetail']);
