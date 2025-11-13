<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\TeacherController;
use App\Models\Chat;
use App\Models\Teacher;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/chats', [ChatController::class,'index']);
Route::get('/api/teachers', [TeacherController::class,'index']);
Route::get('/chat/create', function () {
    return view("create");
});
Route::get('/chat/update/{id}', function ($id) {
    return view("update",["post"=>Chat::findOrFail($id)]);
});
Route::get('/chat/view', function () {
    return view("view");
});
Route::get('/teacher', function () {
    return view('teacher',["post"=>Teacher::all()]);
});
Route::get('/api/chat/{id}', [ChatController::class,'showDetail']);
Route::get('/api/teacher/{id}', [TeacherController::class,'showDetail']);
Route::get('/api/delete/{id}', [ChatController::class,'deleteData']);
Route::get('/api/chats/{id}', [ChatController::class,'showAll']);

//Admin


Route::get('/api/admins',[AdminController::class,'index'] );