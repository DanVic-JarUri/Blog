<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        //El titulo es unico, es texto real
        $title = $this->faker->unique()->realText(55);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'introduction' => $this->faker->realText(255),
            'image' => 'articles/' . $this->faker->image('public/storage/articles', 640, 480, null, false),
            'body' => $this->faker->text(2000),
            'status' => $this->faker->boolean(),
            'user_id' => User::all()->random()->id,
            'category_id' => Category::all()->random()->id,
            //'image' => $this->faker->image('public/storage/articles', 640, 480, null, true) -> public/storage/articles/foto.png
            //'image' => $this->faker->image('public/storage/articles', 640, 480, null, false) -> foto.png
            //'image' => 'articles/' . $this->faker->image('public/storage/articles', 640, 480, null, false) -> articles/foto.png

        ];
    }
}
