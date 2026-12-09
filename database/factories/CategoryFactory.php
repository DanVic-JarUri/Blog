<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $name = $this->faker->unique()->word(10);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'image' => 'categories/' . $this->faker->image(storage_path('app/public/categories'), 640, 480, null, false),
            'is_featured' => $this->faker->boolean(),
            'status' => $this->faker->boolean(),        
        ];

        //'image' => 'categories/' . $this->faker->image(storage_path('app/public/categories'), 640, 480, null, false),
        /*
        La diferencia entre la forma de establecer la ruta de almacenamiento en Category
        y en Article es que, en Category, utilizo storage_path() para obtener la ruta
        física absoluta donde Laravel almacena las imágenes, dentro de storage/app/public.

        En cambio, en Article utilizo la ruta correspondiente al enlace simbólico
        public/storage, que permite acceder públicamente a los archivos almacenados
        físicamente en storage/app/public.
        */
    }
}
