<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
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

        //Crear carpetas categories y articles
        Storage::makeDirectory('articles');
        Storage::makeDirectory('categories');

        /*
        Esta eliminación y creación de carpetas se hace para eliminar las imagenes creadas tras cada ejecución de los seeder,
        de lo contrario las imagenes continuarian en las carpetas y se irian incrementando tras cada nuevo seeder
        */
        
        //Lamar al seeder del user
        $this->call(UserSeeder::class);

        //Factories
        Category::factory(8)->create();
        Article::factory(20)->create();
        Comment::factory(20)->create();

        /*
        Con el user tambien se utilizo el factory, solo que este se esta ejecutando en el UserSeeder y este
        es el que esta siendo llamado en DatabaseSeeder, mientras que con las otras tablas solo se esta utilizando
        el factory, por lo que no es necesario crear otros seeder y es más rapido llamar a los factory directo
        desde DatabaseSeeder
        */
    }
}
