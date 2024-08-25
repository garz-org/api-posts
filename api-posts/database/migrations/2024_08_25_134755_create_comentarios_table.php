<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComentariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comentarios', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->unsignedBigInteger('publicacion_id');
            $table->unsignedBigInteger('persona_id')->nullable();
            $table->unsignedBigInteger('comentario_id')->nullable();
            $table->text('contenido');
            $table->timestamps();
            $table->softDeletes();

            $table->primary(['id', 'publicacion_id']);
            $table->foreign('publicacion_id')->references('id')->on('publicaciones')->onDelete('cascade');
            $table->foreign('persona_id')->references('id')->on('personas')->onDelete('set null');
            $table->foreign('comentario_id')->references('id')->on('comentarios')->onDelete('set null');
       
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('comentarios');
    }
}
