<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Article extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    //Relación de uno a muchos inversa (article-user)
    public function user(){
        return $this->belongsTo(User::class);
    }

    //Relación uno a muchos article-comments
    public function comments(){
        return $this->hasMany(Comment::class);
    }

    //Relación uno a muchos inversa article-category
    public function category(){
        return $this->belongsTo(Category::class);
    }

    #Utilizar slug en lugar del id
    public function getRouteKeyName()
    {
        return 'slug';
        /*
        Con esto, al hacer un post, update, delete o get de los registros, en la url en vez de salir
        el id (que es la PK de la tabla), va a salir el slug, el cual al ser unico tambien sirve para
        realizar las consultas.
        Con esto se protege el id
        */
    }
}
