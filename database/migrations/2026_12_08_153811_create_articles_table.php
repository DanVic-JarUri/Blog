<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->string('introduction', 255);
            $table->string('image', 255);
            $table->text('body');
            $table->boolean('status')->default(0);

            //Relación con usuario (uno a muchosS)
            $table->unsignedBigInteger('user_id')->nullable(); //Permite nulos
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
            
            //Relación con categoría (unoa a muchos)
            $table ->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('set null'); 
                //este se deja como cascade solo para usar los dos metodos, si uno quiere puede dejar los dos iguales

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('articles');
    }
};
