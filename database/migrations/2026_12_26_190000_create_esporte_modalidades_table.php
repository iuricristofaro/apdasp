<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nome com prefixo "esporte_" para não colidir com a tabela "modalidades" que já existe no projeto.
        if (Schema::hasTable('esporte_modalidades')) {
            return;
        }

        Schema::create('esporte_modalidades', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100)->unique();
            $table->string('descricao', 255)->nullable();
            $table->string('treino_dia_horario', 150)->nullable();   // Ex.: Sábados, 9h às 11h
            $table->string('treino_local', 150)->nullable();         // Ex.: Quadra da sede
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('esporte_modalidades');
    }
};
