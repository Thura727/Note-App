<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;


Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class,'index'])->name('home');


Route::middleware(['auth'])
->prefix('notes')
->name('notes.')
->group(function () {
    Route::get('/', [NoteController::class, 'index'])->name('index');
    Route::get('/create', [NoteController::class, 'create'])->name('create');
    Route::post('/', [NoteController::class, 'store'])->name('store');
    Route::get('/{note}', [NoteController::class, 'show'])->name('show');
    Route::get('/{note}/edit', [NoteController::class, 'edit'])->name('edit');
    Route::put('/{note}', [NoteController::class, 'update'])->name('update');
    Route::delete('/{note}', [NoteController::class, 'destroy'])->name('destroy');
});
