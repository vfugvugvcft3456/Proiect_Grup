<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// Rute resource pentru Task CRUD
Route::resource('tasks', App\Http\Controllers\TaskController::class);
