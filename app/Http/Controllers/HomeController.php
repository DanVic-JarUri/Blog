<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth')->except('index');
    }

 
    public function index()
    {
        #Obtener los artículos públicos (1)
        $articles = Article::where('status', 1)
                    ->orderBy('id', 'desc')
                    ->simplePaginate(10);
        
        #Obtener las categorías con estado púplico (1) y destacadas (1)
        $navbar = Category::where([
            ['status', '1'],
            ['is_featured', true]
        ])->paginate(3);

        /*
        Al trabajar con booleanos, hay tres formas de realizar la consulta: con comillas, con numeros, 
        o con true y false. Laravel y MySQL permiten realizar estas comparaciones, convirtiendo los 
        valores según corresponda para encontrar los registros que coincidan.
        */
                    
        return view('home.index', compact('articles', 'navbar'));
        //return view('home')->with('articles', $articles)->with('navbar', $navbar);

        //Son dos formas de hacer lo mismo, pero con compact resulta en menos codigo
        
    }

    public function allCategories(){
        $categories = Category::where('status', 1)
                ->simplePaginate(20);
        
        $navbar = Category::where([
            ['status', 1],
            ['is_featured', 1]
        ])->paginate(3);

        return view('home.all-categories', compact('categories', 'navbar'));
    }
}
