<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('futebol_categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);                          // Ex.: Principal / Adulto, Sub-17
            $table->string('descricao', 300)->nullable();         // Ex.: Equipe principal, a partir de 18 anos.
            $table->string('treino_horario', 150)->nullable();    // Ex.: Quartas, 19h às 21h
            $table->string('treino_local', 150)->nullable();
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('futebol_categorias');
    }
};
