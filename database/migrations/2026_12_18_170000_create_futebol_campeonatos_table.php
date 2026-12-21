<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('futebol_campeonatos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->string('temporada', 20);                 // Ex.: 2026
            $table->boolean('ativo')->default(false);        // o campeonato mostrado no site (só um)
            $table->timestamps();
        });

        Schema::create('futebol_times', function (Blueprint $table) {
            $table->id();
            $table->foreignId('futebol_campeonato_id')->constrained('futebol_campeonatos')->cascadeOnDelete();
            $table->string('nome', 100);
            $table->unsignedSmallInteger('vitorias')->default(0);
            $table->unsignedSmallInteger('empates')->default(0);
            $table->unsignedSmallInteger('derrotas')->default(0);
            $table->unsignedSmallInteger('gols_pro')->default(0);
            $table->unsignedSmallInteger('gols_contra')->default(0);
            $table->smallInteger('ajuste_pontos')->default(0);   // perda ou bônus de pontos (ex.: -3)
            $table->boolean('destaque')->default(false);         // linha destacada (APDASP)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('futebol_times');
        Schema::dropIfExists('futebol_campeonatos');
    }
};
