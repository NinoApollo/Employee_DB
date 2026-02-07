<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $totalPositions = Position::count();
        
        return view('index', compact('totalEmployees', 'totalDepartments', 'totalPositions'));
    });

    Route::controller(EmployeeController::class)->group(function(){
        Route::get('/employees',  'index')->name('employees.index');
        Route::get('/employees/create',  'create')->name('employees.create');
        Route::post('/employees',  'store')->name('employees.store');
        Route::get('/employees/{employee}',  'show')->name('employees.show');
        Route::get('/employees/edit/{employee}',  'edit')->name('employees.edit');
        Route::put('/employees/update/{employee}',  'update')->name('employees.update');
        Route::delete('/employees/destroy/{employee}', 'destroy')->name('employees.destroy');
    });
});

Route::controller(LoginController::class)->group(function(){
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::get('/logout', 'showLogoutConfirmation')->name('logout');
    Route::post('/logout', 'logout');
});