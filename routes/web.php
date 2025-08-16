<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function () {
    Route::get('/ping', fn() => response()->json(['message' => 'pong']));

    // Department Routes
    Route::apiResource('departments', DepartmentController::class);

    // Employee Routes
    Route::apiResource('employees', EmployeeController::class);

    // Attendance Routes
    Route::post('attendance/clock-in', [AttendanceController::class, 'clockIn']);
    Route::put('attendance/clock-out', [AttendanceController::class, 'clockOut']);
    Route::get('attendance/logs', [AttendanceController::class, 'getAttendanceLogs']);
});