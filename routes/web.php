<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizsController;

Route::get('/quizzes', [QuizsController::class, 'index'])->name('quizzes.index');
Route::get('/quizzes/create', [QuizsController::class, 'create'])->name('quizzes.create');
Route::post('/quizzes', [QuizsController::class, 'store'])->name('quizzes.store');
Route::get('/quizzes/{id}/edit', [QuizsController::class, 'edit'])->name('quizzes.edit');
Route::post('/quizzes/{id}', [QuizsController::class, 'update'])->name('quizzes.update');
Route::get('/quizzes/{id}/delete', [QuizsController::class, 'destroy'])->name('quizzes.delete');


Route::get('/', function () {
    return view('welcome');
});
Route::get('/{name}', function ($name) {
    return "Hello " . $name;
});
