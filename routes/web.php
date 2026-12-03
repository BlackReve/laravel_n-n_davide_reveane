<?php

use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TagsController;
use Illuminate\Support\Facades\Route;

// Pagine pubbliche
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/contatti', [PublicController::class, 'contatti'])->name('contacts');

// Invio mail
Route::post('/contattaci', [PublicController::class, 'contattaci'])->name('contattaci');

// CRUD articoli
Route::get('/articles', [ArticlesController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticlesController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticlesController::class, 'store'])->name('articles.store');
Route::get('/articles/{article}', [ArticlesController::class, 'show'])->name('articles.show');
Route::get('/articles/{article}/edit', [ArticlesController::class, 'edit'])->name('articles.edit');
Route::put('/articles/{article}', [ArticlesController::class, 'update'])->name('articles.update');
Route::delete('/articles/{article}', [ArticlesController::class, 'destroy'])->name('articles.destroy');

// Tag
Route::get('/tags/create', [TagsController::class, 'create'])->name('tags.create');
Route::post('/tags', [TagsController::class, 'store'])->name('tags.store');
Route::delete('/tags/{tag}', [TagsController::class, 'destroy'])->name('tags.destroy');

// Articoli collegati a un tag (relazione Many-to-Many)
Route::get('/tags/{tag}/articles', [ArticlesController::class, 'byTag'])->name('articles.byTag');
