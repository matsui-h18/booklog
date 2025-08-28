<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DbController;

Route::get('/', function () {
    return view('login');
});

Route::post('/home',[DbController::class,'home']);

Route::get('db/create',[DbController::class,'create']);
Route::post('db/store',[DbController::class,'store']);