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
//->unique()
       Schema::create('pessoas', function (Blueprint $table) {
    $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    $table->string('nome', 150);
    $table->string('n_doc', 300)->nullable();
    $table->string('pai', 300)->nullable();
    $table->string('mae', 300)->nullable();
    $table->string('tipo_doc', 50)->nullable();
    $table->enum('sexo', ['Masculino', 'Feminino']);
    $table->date('data_nascimento')->nullable();
    $table->string('nacionalidade', 100)->nullable();
    $table->string('profissao', 100)->nullable();

    // Correção: id_morada agora é unsignedBigInteger com chave estrangeira
    $table->unsignedBigInteger('id_morada')->nullable();

    $table->string('foto', 255)->nullable();
    $table->text('desc')->nullable();
    $table->timestamps();
        
    // Definindo a foreign key (chave estrangeira) para moradas.id
    $table->foreign('id_morada')->references('id')->on('moradas')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pessoas');
    }
};
