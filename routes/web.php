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

// コメント投稿画面
Route::get('/post', function () {
    return view('post');
});
Route::post('/post/{id}', [CommentController::class, 'post']);
Route::post('/postcheck/{id}', [CommentController::class, 'postcheck']);
Route::get('/myCommentList', [CommentController::class, 'myCommentList']);

// 書籍登録
Route::get('/bookIndex', [BookController::class, 'index']);
// 書籍新規登録
Route::post('/bookSave', [BookController::class, 'save'])->name('bookSave');
Route::put('/books/{id}', [BookController::class, 'update'])->name('bookUpdate');
Route::get('/bookCheck', [BookController::class, 'bookCheck'])->name('bookCheck');
// 書籍一覧
Route::get('/books', [BookController::class, 'bookShow']);
// 書籍詳細
Route::get('/books/{id}', [BookController::class, 'bookDetail']);
