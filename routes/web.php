<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Life\LifeIndexController;
use App\Http\Controllers\Gallery\GalleryIndexController;
use App\Http\Controllers\Life\LifeUpdateController;
use App\Http\Controllers\Pages\PageShowController;
use App\Http\Controllers\Links\LinksIndexController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Notes\NotesIndexController;
use App\Http\Controllers\Notes\NotesShowController;
use App\Http\Controllers\Posts\PostsIndexController;
use App\Http\Controllers\Books\BooksIndexController;
use App\Http\Controllers\Books\BooksShowController;
use App\Http\Controllers\RssFeedController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/menu', MenuController::class)->name('menu');

Route::get('/about', AboutController::class)->name('about');

Route::get('/feed', RssFeedController::class)->name('feed');

// NOTES
Route::get('/notes', NotesIndexController::class)->name('notes.index');
Route::get('/notes/{note}', NotesShowController::class)->name('notes.show');

// POSTS
Route::get('/posts', PostsIndexController::class)->name('posts.index');

// LINKS
Route::get('/links/{tag?}', LinksIndexController::class)->name('links.index');

// LIFE
Route::get('/life', LifeIndexController::class)->middleware('auth')->name('life.index');
Route::put('/life/{life}', LifeUpdateController::class)->middleware('auth')->name('life.update');

// Pages
Route::get('/garden/{path?}', PageShowController::class)
    ->where('path', '.*')
    ->name('pages.show');

// Gallery
Route::get('/gallery', GalleryIndexController::class)->name('gallery.index');

// Books
Route::get('/books', BooksIndexController::class)->name('books.index');
Route::get('/books/{book}', BooksShowController::class)->name('books.show');
