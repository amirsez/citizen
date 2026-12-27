<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\CitizenController;
use App\Http\controllers\userController;

Route::get('/', function () {
    return view('home.home');
});
Route::get('/home', function () {
    return view('home.home');
});
Route::get("/admin" , [CitizenController::class , "admin"]);
Route::get("/user/login" , [userController::class , "homeLogin"]);
Route::post("/login" , [userController::class , "login"]);
Route::get("/user/logout" , [userController::class , "logout"]);
Route::post("/register" , [userController::class , "register"]);
// Route::post("/admin" , [userController::class , "register"]);