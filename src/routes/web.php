<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;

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