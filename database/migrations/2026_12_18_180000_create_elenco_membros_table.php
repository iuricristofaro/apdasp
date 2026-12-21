<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('elenco_membros', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->unsignedSmallInteger('numero')->nullable();      // camisa (a comissão técnica não tem)
            $table->string('posicao', 30);                           // Goleiro, Defensor, Meio-campista, Atacante, Comissão técnica
            $table->string('funcao', 60)->nullable();                // Ex.: Técnico (para a comissão técnica)
            $table->string('foto')->nullable();
            $table->string('foto_mini')->nullable();
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('posicao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('elenco_membros');
    }
};
