<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DbController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('login');
});

Route::post('/home',[DbController::class,'home']);

Route::post('/post',[CommentController::class,'post']);
Route::post('/postcheck',[CommentController::class,'postcheck']);
