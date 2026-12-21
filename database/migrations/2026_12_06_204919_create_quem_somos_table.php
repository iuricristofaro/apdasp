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
        Schema::create('quem_somos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo')->default('Quem somos');
            $table->string('subtitulo')->nullable();
            $table->string('titulo_secao')->default('Nossa associação');
            $table->text('texto_fundacao')->nullable();
            $table->text('texto_atual')->nullable();
            $table->text('missao')->nullable();
            $table->text('visao')->nullable();
            $table->text('valores')->nullable();
            $table->string('cta_titulo')->nullable();
            $table->string('cta_botao')->nullable();
            $table->string('cta_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quem_somos');
    }
};
