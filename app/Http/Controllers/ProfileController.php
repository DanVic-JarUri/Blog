<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\Article;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Profile $profile)
    {
        //Obtener artículos públicos del usuario
        $articles = Article::where([
            ['user_id', $profile->user_id],
            ['status', 1]
        ])->simplePaginate(8);

        //Vista accesible por acualquier usuario en donde se mostraran los artículos
        return view('subscriber.profiles.show', compact('profile','articles'));

    }

    public function edit(Profile $profile)
    {
        $this->authorize('view', $profile);
        return view('subscriber.profiles.edit', compact('profile'));
    }

    public function update(ProfileRequest $request, Profile $profile)
    {
        $this->authorize('update', $profile);
        /** @var \App\Models\User $user */
        //Notación PHPDoc para ayudar a Intelephense a identificar la variable $user como una instancia del modelo User
        $user = Auth::user();

        if($request->hasFile('photo')){
            //Eliminar foto anterior
            //File::delete(public_path('storage/' . $profile->photo));
            if ($profile->photo) {
                Storage::disk('public')->delete($profile->photo);
            }
            //Asignar nueva foto
            //$profile['photo'] = $request->file('photo')->store('profiles');
            $photo = $request['photo']->store('profiles'); #Esta es otra forma de hacerlo 
        }
        else{
            $photo = $user->profile->photo;
        }

        //El metodo de actualización sera distinto debido a que se actualizaran dos modelos

        //Asignar nombre y correo (datos de Usuario)
        $user->full_name = $request->full_name;
        $user->email = $request->email;

        //Asignar foto (Profile)
        $user->profile->photo = $photo;

        //Asignar datos adicionales de Perfil
        $user->profile->profession = $request->profession;
        $user->profile->about = $request->about;
        $user->profile->twitter = $request->twitter;
        $user->profile->linkedin = $request->linkedin;
        $user->profile->facebook = $request->facebook;

        //Guardar campos de usuario y perfíl
        $user->save(); #Da error sin la notación PHPDoc
        $user->profile->save(); #Este funciona porque intelephense reconoce que es una instancia de profile debido a la relación definida en el modelo

        return redirect()->route('profiles.edit', $user->profile->id);

        /* Asi sería utilizando el metodo update. Ambas formas son validas, pero voy a dejar la del profesor y esta
           comentada para tener ambas formas de realizar una modificación
        $user->update([
            'full_name' => $request->full_name,
            'email' => $request->email
        ]);
        
        $user->profile->update([
            'photo' => $photo
        ]);

        También voy a dejar el metodo transaction

        DB::transaction(function () use ($user, $photo, $request) {

            $user->update([
                'full_name' => $request->full_name,
                'email' => $request->email
            ]);

            $user->profile->update([
                'photo' => $photo
            ]);

        });
        */
    }


    public function destroy(Profile $profile)
    {
        //
    }
}
