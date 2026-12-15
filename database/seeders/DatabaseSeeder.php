<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //Eliminar carpetas articles y categories
        Storage::deleteDirectory('articles');
        Storage::deleteDirectory('categories');
        Storage::deleteDirectory('profiles');

        //Crear carpetas categories y articles
        Storage::makeDirectory('articles');
        Storage::makeDirectory('categories');
        Storage::makeDirectory('profiles');

        /*
        Esta eliminación y creación de carpetas se hace para eliminar las imagenes creadas tras cada ejecución de los seeder,
        de lo contrario las imagenes continuarian en las carpetas y se irian incrementando tras cada nuevo seeder
        */
        
        //Lamar al seeder del user
        $this->call(UserSeeder::class);

        //Llamar seeder de Profile
        //$this->call(ProfileSeeder::class);

        //Factories
        Category::factory(8)->create();
        Article::factory(20)->create();
        Comment::factory(20)->create();


        /*
        Con el user tambien se utilizo el factory, solo que este se esta ejecutando en el UserSeeder y este
        es el que esta siendo llamado en DatabaseSeeder, mientras que con las otras tablas solo se esta utilizando
        el factory, por lo que no es necesario crear otros seeder y es más rapido llamar a los factory directo
        desde DatabaseSeeder

        Como existe una relación de uno a uno entre User y Profile, la manera de generar los registros de profile
        es distinta: fue necesario crear su propio seeder y asignar un profile a cada user
        */
    }
}
