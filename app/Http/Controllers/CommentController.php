<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function index()
    {
        //Obtener los comentarios en los artículos publicados por el usuario
        $comments = DB::table('comments as c')
                        ->join('articles as a', 'c.article_id', '=', 'a.id')
                        ->join('users as u', 'c.user_id', '=', 'u.id')
                        ->select('c.id', 'c.value', 'c.description', 'a.title', 'u.full_name')
                        ->where('a.user_id', Auth::user()->id)
                        ->orderBy('a.id', 'desc')
                        ->get();
        
        return view('admin.comments.index', compact('comments'));
    }

    public function create()
    {
        //
    }

    public function store(CommentRequest $request)
    {
        //Verificar si el usuario ha escrito un comentario en el artículo anteriormente
        $result = Comment::where('user_id', Auth::user()->id) #Busca los comentarios escritos por el usuario
                            ->where('article_id', $request->article_id) #Busca los comentarios del artículo que se esta viendo
                            ->exists(); #Devuelve true o false
        /*En esta consulta estoy buscando los comentarios escritos por el usuario y los comentarios asociados al artículo visto
          Se conservan solo los resultados que cumplasn ambas condiciones a la vez y con exists() no estoy obteniendo los
          registros de la db, si no que almaceno un true si existe el registro o un false si no existe
        */
        //Obtener slug y estado del artículo comentado
        $article = Article::select('status', 'slug')->find($request->article_id);

        //Si el artículo es público y no existe el comentario
        if(!$result and $article->status == 1){//si $result NO es verdadero y status es 1
            Comment::create([
                'value' => $request->value,
                'description' => $request->description,
                'user_id' => Auth::user()->id,
                'article_id' => $request->article_id
            ]);

            return redirect()->action([ArticleController::class, 'show'], [$article->slug]);
        }
        else{
            return redirect()->action([ArticleController::class, 'show'], [$article->slug])
                               ->with('success-error', 'Solo puedes comentar una vez por artículo');
        }
    }

    public function show(Comment $comment)
    {
        //
    }

    public function edit(Comment $comment)
    {
        //
    }

    public function update(Request $request, Comment $comment)
    {
        //
    }


    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->action([CommentController::class, 'index'], compact('comment'))
                               ->with('success-delete', 'Comentario eliminado con éxito');
    }
}
