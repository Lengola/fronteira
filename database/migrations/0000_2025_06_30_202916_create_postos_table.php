<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('postos', function (Blueprint $table) {
    $table->id();
    $table->string('nome', 100)->unique();
    $table->unsignedBigInteger('id_morada')->nullable();
    $table->string('latitude', 255);
    $table->string('longitude', 255);
   $table->enum('tipo', ['Rodoviário', 'Aéreo', 'Marítimo']);
    $table->enum('estado', ['Ativo', 'Inativo']);
    $table->text('desc')->nullable();
    $table->unsignedBigInteger('user_id')->nullable();
    $table->timestamps();

    $table->foreign('id_morada')->references('id')->on('moradas')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postos');
    }
};
