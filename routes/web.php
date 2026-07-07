<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\postController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [postController::class, 'index'])->name(name: 'posts.index');

Route::get('/posts/create', [postController::class, 'create'])->name(name: 'posts.create');

Route::post('/posts', [postController::class, 'store'])->name(name: 'posts.store');

Route::get('/posts/{post}', [postController::class, 'show'])->name(name: 'posts.show');

Route::get('/posts/{post}/edit', [postController::class, 'edit'])->name(name: 'posts.edit');

Route::put('/posts/{post}', [postController::class, 'update'])->name(name: 'posts.update');

Route::delete('/posts/{post}', [postController::class, 'destroy'])->name(name: 'posts.destroy');
