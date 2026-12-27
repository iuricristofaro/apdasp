<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Prefixo "esporte_" para não colidir com a tabela "resultados" que já existe no projeto.
        // Precisa rodar DEPOIS da migration das modalidades (esporte_modalidades).
        if (Schema::hasTable('esporte_resultados')) {
            return;
        }

        Schema::create('esporte_resultados', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->string('competicao', 120);                           // Ex.: Campeonato Paulista
            $table->foreignId('esporte_modalidade_id')->nullable()
                ->constrained('esporte_modalidades')->nullOnDelete();
            $table->string('mandante', 100);
            $table->unsignedSmallInteger('gols_mandante');
            $table->string('visitante', 100);
            $table->unsignedSmallInteger('gols_visitante');
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'data']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('esporte_resultados');
    }
};
