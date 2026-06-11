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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            // Dados gerais
            $table->string('nome');
            $table->string('codigo')->unique();
            $table->string('fabricante');
            $table->decimal('preco', 10, 2);
            $table->integer('quantidade');
            $table->integer('estoque_minimo');

            // Dados específicos da indústria
            $table->string('numero_serie')->unique();
            $table->string('compatibilidade');
            $table->integer('vida_util_horas');
            $table->string('localizacao');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};