<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('noticias_site', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('slug')->unique();            // endereço amigável: /noticias/titulo-da-noticia
            $table->string('resumo', 300)->nullable();   // texto curto do cartão
            $table->longText('conteudo');
            $table->string('capa')->nullable();          // foto grande (até 1600 px)
            $table->string('capa_mini')->nullable();     // foto do cartão (até 600 px)
            $table->date('data_publicacao');
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('data_publicacao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('noticias_site');
    }
};
