<?php

use App\Livewire\Tasks\TaskManager;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tasks', TaskManager::class)->name('tasks.index');
