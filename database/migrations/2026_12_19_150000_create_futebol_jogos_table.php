<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('futebol_jogos', function (Blueprint $table) {
            $table->id();
            $table->date('data_jogo');
            $table->time('horario')->nullable();
            $table->string('competicao', 60);                         // Campeonato, Amistoso...
            $table->string('adversario', 100);
            $table->string('mando', 10)->default('casa');            // casa | fora
            $table->string('local', 150)->nullable();
            $table->string('situacao', 20)->default('agendado');     // agendado | realizado | adiado | cancelado
            $table->unsignedTinyInteger('gols_apdasp')->nullable();
            $table->unsignedTinyInteger('gols_adversario')->nullable();
            $table->timestamps();

            $table->index(['situacao', 'data_jogo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('futebol_jogos');
    }
};
