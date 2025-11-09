<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

Route::get('/', function () {
    return view('app.home');
});

Route::get("/home", [AppController::class, "home"])->name("home");
Route::get("/courses/{category}", [AppController::class, "courses"])->name("courses");
Route::get("/detail/{id}", [AppController::class, "detail"])->name("detail");
Route::get("/authors", [AppController::class, "authors"])->name("authors");
Route::get("/authors/{id}", [AppController::class, "authorsDetail"])->name("authors");
Route::get("/popular/{page}", [AppController::class, "popular"])->name("popular");
Route::get("/about", fn() => view("app.about"))->name("about");
