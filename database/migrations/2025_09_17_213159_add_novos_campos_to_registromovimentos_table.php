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
        Schema::table('registromovimentos', function (Blueprint $table) {
            $table->string('Pai')->default("Nenhu");
            $table->string('mae')->default("Nenhu");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registromovimentos', function (Blueprint $table) {
            $table->dropColumn(['pai', 'mae']);
        });
    }
};
