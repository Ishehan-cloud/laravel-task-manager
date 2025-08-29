<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $totalTasks = $user->tasks()->count();
    $doneTasks = $user->tasks()->where('status', 'done')->count();
    $pendingTasks = $totalTasks - $doneTasks;
    $recentTasks = $user->tasks()->latest()->limit(5)->get();

    return view('dashboard', compact('totalTasks', 'doneTasks', 'pendingTasks', 'recentTasks'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Task resource routes
    Route::resource('tasks', TaskController::class);
});

require __DIR__.'/auth.php';
