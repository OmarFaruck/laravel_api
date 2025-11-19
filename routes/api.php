<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlightController;
// use App\Http\Controllers\StudentController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\ContactController;  
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\StudentsController;

 
Route::apiResource('/sale', SaleController::class);
Route::apiResource('/customer', CustomerController::class);
Route::apiResource('/students', StudentsController::class);
 Route::resource('/Student', StudentController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
