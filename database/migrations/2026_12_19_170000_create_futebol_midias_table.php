<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('futebol_midias', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 10);                     // foto | video
            $table->string('titulo', 120);                  // legenda da foto ou título do vídeo
            $table->string('descricao', 200)->nullable();   // só para vídeo
            $table->string('imagem')->nullable();           // foto grande (ou capa do vídeo)
            $table->string('miniatura')->nullable();
            $table->string('video_url', 300)->nullable();   // YouTube / Vimeo
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['tipo', 'ativo', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('futebol_midias');
    }
};
