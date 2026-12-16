<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Controlador principal
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/all-categories', [HomeController::class, 'allCategories'])->name('home.allCategories');

/*
-----------------------------
    Adiministrador
-----------------------------
*/

Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

/*
-----------------------------
    Artículos
-----------------------------
*/
#Index
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

#Create y Store
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');

#Edit y update
Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');

#Delete
Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

#Show (este es el único metodo público)
Route::get('/article/{article}', [ArticleController::class, 'show'])->name('articles.show');

/*
-----------------------------
    Categorías
-----------------------------
*/

Route::resource('categories', CategoryController::class)
                ->except('show')
                ->names('categories');
/*
Esta es una forma más corta de establecer las rutas. Como todas las rutas empiezan por
'categories', esta se pone al inicio. Luego se llama al controladorcorrespondiente y laravel
se encarga de completar la ruta con los metodos dentro de este.
Como no se va a utilizar el metodo show, le decimos a laravel que no genere esa ruta
names() cumple la misma funcion que name()
*/

//Resource no crea las rutas para metodos creados por uno
Route::get('/category/{category}', [CategoryController::class, 'detail'])->name('categories.detail');

/*
-----------------------------
    Comentarios
-----------------------------
*/
Route::resource('comments', CommentController::class)
        ->only('index', 'destroy')->names('comments');

Route::post('/comment', [CommentController::class, 'store'])->name('comments.store');

/*
-----------------------------
    Perfiles
-----------------------------
*/
Route::resource('profiles', ProfileController::class)
                ->only('show', 'edit', 'update')->names('profiles');

Auth::routes();