<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos_oficinas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao')->nullable();
            $table->string('dia_horario', 150)->nullable();          // Ex.: Sábados, 14h às 16h
            $table->string('local', 150)->nullable();
            $table->unsignedSmallInteger('vagas')->nullable();       // vazio = sem limite
            $table->boolean('inscricoes_abertas')->default(true);
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos_oficinas');
    }
};
