<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Department Routes
Route::apiResource('departments', DepartmentController::class);

// Employee Routes
Route::apiResource('employees', EmployeeController::class);

// Attendance Routes
Route::post('attendance/clock-in', [AttendanceController::class, 'clockIn']);
Route::put('attendance/clock-out', [AttendanceController::class, 'clockOut']);
Route::get('attendance/logs', [AttendanceController::class, 'getAttendanceLogs']);

// Dashboard Route
Route::get('dashboard', [DashboardController::class, 'index']);
