<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_noticias_table.php
public function up()
{
    Schema::create('noticias', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');
        $table->text('resumo');
        $table->longText('conteudo');
        $table->string('imagem')->nullable();
        $table->string('autor')->nullable();
        $table->boolean('publicado')->default(false);
        $table->foreignId('posto_id')->constrained('postos')->onDelete('cascade');
         $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
};
