<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /*
        User::all(): obtiene todos los registros
        each(): recorre cada usuario
        */
        User::all()->each(function ($user) {
            //crear un perfil
            Profile::factory()->create([
                //asignar al perfil el usuario que se esta recorriendo
                'user_id' => $user->id,
            ]);
        });
    }
}
