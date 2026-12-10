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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('photo', 255)->nullable();

            //Desarrollo de evaluación Unidad 2
            $table->string('profession', 60)->nullable();
            $table->string('about', 255)->nullable();
            $table->string('twitter', 100)->nullable();
            $table->string('linkedin', 100)->nullable();
            $table->string('facebook', 100)->nullable();

            //Relación uno a uno con user (primera forma)
            $table->unsignedBigInteger('user_id')->unique();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade') //Si el usuario es eliminado, el perfil tambien
                ->onUpdate('cascade');
            /*
            onDelete y onUpload es para especificar lo que sucede en la profile si hay un cambio o eliminación
            de algun registro en la tabla user
            */
            
            //Segunda forma
            //$table->foreignId('user_id')->constrained();
            
            /*
            en la segunda forma se usan convenciones de laravel. Con el constrained, laravel
            sabe que el campo de referencia es el id de la tabla user
            */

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
        Schema::dropIfExists('profiles');
    }
};
