<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

use App\Http\Controllers\ChirpController;


Route::get('/', [ChirpController::class, "index"]);
