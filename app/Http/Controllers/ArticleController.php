<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        //Obtener los datos del usuario autentificado
        $user = Auth::user();

        //Obtener los articulos publicados por el usuario
        $articles = Article::where('user_id', $user->id)
                    ->orderBy('id', 'desc')
                    ->simplePaginate(10);
        
        //esta es una vista privada en donde cada usuario va a poder ver sus articulos publicados
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::select(['id', 'name'])
                                ->where('status', 1)
                                ->get();
        
        //Vista privada
        return view('admin.articles.create', compact('categories'));
    }

    public function store(ArticleRequest $request)
    {
        //Obtener id del usuario y asignarlo al campo user_id de article
        $request->merge([
            'user_id' => Auth::user()->id,
        ]);

        //Guardar la solicitud en una variable
        $article = $request->all();

        //Validar si hay un archivo en el request (image)
        if($request->hasFile('image')){
            $article['image'] = $request->file('image')->store('articles');
        }

        Article::create($article);

        return redirect()->action([ArticleController::class, 'index'])
                            ->with('success-create', 'Artícluo creado con éxito');
    }

    public function show(Article $article)
    {
        //Comprueba que el articulo al que se quiere acceder sea publico
        $this->authorize('published', $article);
        
        /*
        comments() viene del modelo de Article y corresponde a la relación de uno muchos que tiene con Comment
        $comments obtiene los comentarios asociados a cada articulo correspondiente y muestra los primeros 5.
        */
        $comments = $article->comments()->simplePaginate(5);

        /*
        Retorna a una vista publica, ya que cualquier usuario puede ver los articulos publicados y los comentarios
        asociados a ellos
        */
        return view('subscriber.articles.show', compact('article', 'comments'));
    }

    public function edit(Article $article)
    {
        $this->authorize('view', $article);
        //Es lo mismo que el create, pero llama a una vista distinta
         $categories = Category::select(['id', 'name'])
                                ->where('status', 1)
                                ->get();
        
        //Vista privada
        return view('admin.articles.edit', compact('categories', 'article'));
    }


    public function update(ArticleRequest $request, Article $article)
    {
        $this->authorize('update', $article);

        //Si el usuario sube una nueva imagen
        if($request->hasFile('image')){
            //Eliminar imagen anterior de la carpeta articles en storage
            File::delete(public_path('storage/' . $article->image));
            //Asignar la  nueva imagen (guardar ruta de almacenamiento)
            $article['image'] = $request->file('image')->store('articles');
        }

        //actualizar datos
        $article->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'introduction' => $request->introduction,
            'body' => $request->body,
            'user_id' => Auth::user()->id,
            'category_id' => $request->category_id,
            'status' => $request->status
        ]);

        return redirect()->action([ArticleController::class, 'index'], compact('article'))
                            ->with('success-update', 'Artícluo actualizado con éxito');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        //Eliminar imagen del artículo
        if($article->image){
            //File::delete(public_path('storage/' . $article->image));
            Storage::disk('public')->delete($article->image);
            /*
            Ambas lineas hacen lo mismo, solo que en la segunda no es necesario especificar 
            la ruta completa ya que:
                - Le estamos diciendo que trabaje con la carpeta public
                - Laravel utiliza la configuración de filesystems para completar la ruta,
                  obteniendo: storage/app/public 
            */
        }

        //Eliminar artículo
        $article->delete();

        return redirect()->action([ArticleController::class, 'index'], compact('article'))
                            ->with('success-delete', 'Artícluo eliminado con éxito');
    }
}
