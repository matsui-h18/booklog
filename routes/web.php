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
Route::get('/post/{id}', [CommentController::class, 'post']);
Route::post('/postCheck', [CommentController::class, 'postCheck']);
Route::get('/myCommentList', [CommentController::class, 'myCommentList']);
Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');

// 書籍登録-フォーム
Route::get('/bookIndex', [BookController::class, 'index']);
// 書籍登録-
Route::post('/bookSave', [BookController::class, 'save'])->name('bookSave');
Route::put('/books/{id}', [BookController::class, 'update'])->name('bookUpdate');
Route::get('/bookCheck', [BookController::class, 'bookCheck'])->name('bookCheck');
// 非同期検索用
Route::get('/booksFetch', [BookController::class, 'booksFetch'])->name('booksFetch');

// 書籍一覧
Route::get('/books', [BookController::class, 'bookShow']);
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');
// 書籍詳細
Route::get('/books/{id}', [BookController::class, 'bookDetail']);
