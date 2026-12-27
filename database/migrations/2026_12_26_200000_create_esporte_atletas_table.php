<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Prefixo "esporte_" para não colidir com a tabela "atletas" que já existe no projeto.
        // Precisa rodar DEPOIS da migration das modalidades (esporte_modalidades).
        if (Schema::hasTable('esporte_atletas')) {
            return;
        }

        Schema::create('esporte_atletas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->foreignId('esporte_modalidade_id')->nullable()
                ->constrained('esporte_modalidades')->nullOnDelete();
            $table->string('foto')->nullable();
            $table->string('foto_mini')->nullable();
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('esporte_atletas');
    }
};
