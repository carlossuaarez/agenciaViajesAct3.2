<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\EmployeeController;

use App\Http\Controllers\UserController;

Route::view('/', 'agency.home')->name('home');
Route::view('/services', 'agency.services')->name('services');
Route::view('/contact', 'agency.contact')->name('contact');
Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id'          => 1,
        'emp_firstname'   => 'Juan',
        'emp_lastname'    => 'Pérez García',
        'emp_birth_date'  => '1990-05-15',
        'emp_hire_date'   => '2025-01-10',
        'salary'          => 25000.50,
    ]);

    return 'Empleado creado correctamente';
});

Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/create', [UserController::class, 'create'])->name('user.create');



Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create', [RecursoController::class, 'create'])->name('recursos.create');
Route::get('/users-with-resources', [UserController::class, 'withResources'])->name('users.withResources');


Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.born');