<?php
 
 use App\Http\Controllers\authController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
    
Route::get('/auth.register',[authController::class,'registerpage'])->name("registerpage");
Route::get('/auth.login',[authController::class,'loginpage'])->name("loginpage");
Route::post('/user',[authController::class,'registeruser'])->name("registeruser");
Route::post('/login-user',[authController::class,'loginuser'])->name("loginuser");