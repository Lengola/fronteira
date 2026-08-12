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
        Schema::create('veiculos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_veiculo', 50);
            $table->string('marca', 100);
            $table->string('modelo', 100)->nullable();
            $table->string('cor', 50)->nullable();
            $table->string('matricula', 20);//->unique();
            $table->string('pais_origem', 100)->nullable();;
            $table->year('ano_fabrico')->nullable();
            $table->string('n_chassi', 50)->unique()->nullable();
            $table->string('n_motor', 50)->unique()->nullable();
            $table->text('dsc')->nullable();//ver depois como implementar no controller e modal
            $table->enum('estado', ['Ativo', 'Inativo', 'Apreendido'])->default('Ativo');
            $table->enum('finalidade', ['Passageiros', 'Carga', 'Misto'])->default('Passageiros');
            $table->foreignId('proprietario_id')->constrained('pessoas')->onDelete('cascade');
            $table->foreignId('registromovimentos_id')->constrained('registromovimentos')->onDelete('cascade');
            $table->foreignId('posto_id')->constrained('postos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');//ainda não esta implementado
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('veiculos');
    }
};
