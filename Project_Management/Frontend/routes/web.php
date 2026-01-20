<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});


Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/employees', function () {
    return view('employees.index');
});

Route::get('/projects', function () {
    return view('projects.index');
});

Route::get('/assign-project', function () {
    return view('assign-project');
});

Route::get('/view-assignments', function () {
    return view('view-assignments');
});

Route::get('/my-projects', function () {
    return view('my-projects');
});

