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
         Schema::create('registromovimentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pessoa_id')->constrained()->onDelete('cascade'); // chave estrangeira
            $table->enum('movimento', ['Entrada', 'Saída','Estadia']);
            $table->string('situacao')->nullable();
            $table->date('data')->nullable();
            $table->string('proveniencia')->nullable();
            $table->integer('idade')->nullable();
            $table->string('local_entrada')->nullable();
            $table->string('acompanhado')->default(false);
            $table->json('acompanhantes')->nullable();
            $table->string('tem_mercadoria')->default(false);
            $table->json('mercadorias')->nullable();
            $table->string('instituicao')->nullable();
            $table->string('meio_transporte')->nullable();
            $table->string('descricao_do_meio')->nullable();
            $table->text('outras_informacao')->nullable();
            $table->string('image')->nullable();
            $table->string('posto')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registromovimentos');
    }
};
