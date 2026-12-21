<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_home', function (Blueprint $t) {
            $t->id();
            $t->string('secao', 20)->index(); // slider | noticias | calendario | servicos | parceiros
            $t->string('titulo', 150);
            $t->text('descricao')->nullable();
            $t->string('link')->nullable();
            $t->string('imagem')->nullable();
            $t->date('data')->nullable();      // notícias e calendário
            $t->string('hora', 20)->nullable(); // calendário
            $t->string('local', 150)->nullable(); // calendário
            $t->string('categoria', 20)->nullable(); // calendário
            // slider: dois botões, tema (escuro|amarelo|azul) e forma do logo
            $t->string('botao', 40)->nullable();
            $t->string('botao2', 40)->nullable();
            $t->string('link2')->nullable();
            $t->string('tema', 20)->nullable();
            $t->boolean('forma')->default(false);
            $t->unsignedInteger('ordem')->default(0);
            $t->boolean('ativo')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_home');
    }
};
