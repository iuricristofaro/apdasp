<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transparencia_documentos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');                 // Balanço patrimonial
            $table->unsignedSmallInteger('ano');      // 2025
            $table->string('arquivo');                // caminho no disco public
            $table->string('nome_original')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('ano');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transparencia_documentos');
    }
};
