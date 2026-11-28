<?php
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::apiResource('students', StudentController::class);
Route::apiResource('courses', CourseController::class);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
