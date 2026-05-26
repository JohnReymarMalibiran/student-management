<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// This redirects the main page directly to the student dashboard
Route::get('/', function () {
    return redirect()->route('students.index');
});

// This automatically creates all the CRUD routes for us
Route::resource('students', StudentController::class);