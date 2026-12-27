<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Prefixo "esporte_" para não colidir com a tabela "campeonatos" que já existe no projeto
        // (e que não é a mesma coisa que a Tabela de classificação do futebol).
        // Precisa rodar DEPOIS da migration das modalidades (esporte_modalidades).
        if (Schema::hasTable('esporte_campeonatos')) {
            return;
        }

        Schema::create('esporte_campeonatos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->foreignId('esporte_modalidade_id')->nullable()
                ->constrained('esporte_modalidades')->nullOnDelete();
            $table->date('data');
            $table->string('hora', 5)->nullable();            // 14:00
            $table->string('local', 150)->nullable();
            $table->text('descricao')->nullable();            // uso interno por enquanto
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'data']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('esporte_campeonatos');
    }
};
