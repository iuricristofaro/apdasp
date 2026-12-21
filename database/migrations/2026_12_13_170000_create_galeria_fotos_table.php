<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeria_fotos', function (Blueprint $table) {
            $table->id();
            $table->string('legenda')->nullable();
            $table->string('categoria', 30);          // Futebol, Eventos, Ações sociais, Festas
            $table->string('imagem');                 // versão grande (até 1600 px)
            $table->string('miniatura');              // versão da grade (até 600 px)
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('categoria');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeria_fotos');
    }
};
