<?php

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;    

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/chat/create', [ChatController::class,'storeData'])->name("chat.post");
Route::post('/chat/update', [ChatController::class,'updateData'])->name("chat.update");
Route::post('/admin/login', [AdminController::class,'login']);
Route::post('/admin/register', [AdminController::class,'storeData']);