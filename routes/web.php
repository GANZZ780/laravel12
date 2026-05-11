<?php


use App\Http\Controllers\studentcontroller;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

// students
Route::get('/students', [studentcontroller::class, 'index'])-> name('students.index');
Route::post('/students', [studentcontroller::class, 'store'])-> name('students.store');
Route::get('/students/create', [studentcontroller::class, 'create'])-> name('students.create');