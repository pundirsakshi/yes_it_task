<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('users', UserController::class);
Route::get('users-export-csv', [UserController::class, 'exportCSV'])->name('users.export.csv');
Route::get('users-export-pdf', [UserController::class, 'exportPDF'])->name('users.export.pdf');

