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
Rutas del administrador
-----------------------------
*/
Route::namespace('App\Http\Controllers')->prefix('admin')->group(function(){

    //Artículos
    Route::resource('articles', 'ArticleController')
            ->except('show')->names('articles');

    //Categorías
    Route::resource('categories', 'CategoryController')
                ->except('show')
                ->names('categories');

    //Comentarios
    Route::resource('comments', 'CommentController')
        ->only('index', 'destroy')->names('comments');

});

/*
-----------------------------
    Artículos
-----------------------------
*/
#Show (este es el único metodo público)
Route::get('/article/{article}', [ArticleController::class, 'show'])->name('articles.show');

/*
-----------------------------
    Categorías
-----------------------------
*/

//Resource no crea las rutas para metodos creados por uno
Route::get('/category/{category}', [CategoryController::class, 'detail'])->name('categories.detail');

/*
-----------------------------
    Comentarios
-----------------------------
*/
Route::post('/comment', [CommentController::class, 'store'])->name('comments.store');

/*
-----------------------------
    Perfiles
-----------------------------
*/
Route::resource('profiles', ProfileController::class)
                ->only('show', 'edit', 'update')->names('profiles');

Auth::routes();