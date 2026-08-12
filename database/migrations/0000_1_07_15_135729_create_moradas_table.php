<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('moradas', function (Blueprint $table) {
            $table->id();
            $table->string('pais', 100)->nullable();;
            $table->string('provincia', 100)->nullable();;
            $table->string('municipio', 100)->nullable();;
            $table->string('bairro', 100)->nullable();;
            $table->string('rua', 150)->nullable();
            $table->text('desc')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('moradas');
    }
};
