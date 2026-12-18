<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DepartmentQueryController;
use App\Http\Controllers\EmployeeSelectController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/employees', [EmployeeController::class, 'index']);
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/departments/with-employees',[DepartmentQueryController::class, 'departmentsWithEmployees']);

Route::get(
    '/departments/without-employees',
    [DepartmentQueryController::class, 'departmentsWithoutEmployees']
);



Route::get('/employees/select', [EmployeeSelectController::class, 'index']);