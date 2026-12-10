<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        //Creo un solo nombre de usuario para todas las redes sociales
        $user = $this->faker->userName();
        return [
            'photo' => $this->faker->optional()->passthrough(
                'profiles/' . $this->faker->image(storage_path('app/public/profiles'), 640, 480, null, false)),

            /*jobTitle genera un trabajo real, mientras que substr permite limitar la longitud del texto generado
            para que no haya problemas con la base de datos*/
            'profession' => substr($this->faker->jobTitle(), 0, 60),
            'about' => $this->faker->realText(255),
            'twitter' => $this->faker->optional(0.5)->passthrough('https://www.twitter.com/' . $user),
            'linkedin' => $this->faker->optional(0.7)->passthrough('https://www.linkedin/in/' . $user),
            'facebook' => $this->faker->optional(0.9)->passthrough('https://www.facebook.com/' . $user),
            'user_id'=>User::all()->random()->id,
            /*
            optional: devuelve null, es decir, en el caso de photo, no crea la imagen y en el caso de los textos,
                      no los crea, pero no basta que en la base de datos quede null
            passthrough: en el caso de photo, la imagen no se crea con optional, pero en la base de datos
                        se estaria almacenando la url (profiles/), no quedaria nulo. Lo mismo con las redes sociales
                        se almacenaria la url cin el nombre de usuario, pero con este parametro eso no sucede
            
            Resumiendo, optional permite que algunos registros sean nulos, pero aun asi en la base de datos se estarian
            almacenando las url, pero con passthrough eso ya no sucede, guardando null en la DB cuando no se crea
            el usuario o la foto.

            El decimal dentro de optional indica la probabilidad de generar un dato. Es decir, alrededor de un 50% de los
            registros tendran twitter, el 70% tendra linkedin y el 90% tendra facebook
            */
        ];
    }
}
