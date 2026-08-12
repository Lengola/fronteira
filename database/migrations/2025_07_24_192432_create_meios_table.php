<?php

// database/migrations/xxxx_xx_xx_create_meios_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMeiosTable extends Migration
{
    public function up()
    {
        Schema::create('meios', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['Viatura', 'Arma', 'Comunicação', 'Informática', 'Outro']);
            $table->string('nome', 150);
            $table->string('numero_serie', 100)->nullable();
            $table->text('descricao')->nullable();
            $table->string('estado', 100)->default('Operacional'); // ou Em Manutenção, Inoperacional
            $table->date('data_aquisicao')->nullable();
            $table->string('responsavel', 100)->nullable(); // pessoa ou setor responsável
            $table->foreignId('posto_id')->constrained('postos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('meios');
    }
}
