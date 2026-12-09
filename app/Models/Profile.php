<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /*
    guarded es lo inverso a fillable. En vez de indicar los campos que se pueden asignar 
    de forma manual o de forma masiva, indica que campos no se pueden asignar de estas formas.
    */

    //Relación uno a uno inversa (profile - user)
    public function user(){
        return $this->belongsTo(User::class);
        /*
        belongsTo(): cuando el modelo contiene la clave foránea y pertenece al otro modelo.
        */
    }
}
