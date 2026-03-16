<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeController;

Route::get('/employees', [EmployeeController::class, 'index'])->name('show.employees');
Route::post('/employees', [EmployeeController::class, 'store'])->name('register.employees');
Route::get('/payroll/{id}', [EmployeeController::class, 'payroll'])->name('payroll');

