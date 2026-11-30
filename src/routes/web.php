<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'agency.home')->name('home');
Route::view('/services', 'agency.services')->name('services');
Route::view('/contact', 'agency.contact')->name('contact');