<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabela de uma linha só: os dados que aparecem nos cartões da página "Fale conosco".
        Schema::create('contato_dados', function (Blueprint $table) {
            $table->id();
            $table->string('endereco', 300)->nullable();      // linhas separadas por Enter
            $table->string('whatsapp', 20)->nullable();       // só dígitos
            $table->string('email')->nullable();
            $table->string('atendimento', 300)->nullable();   // "Dias e horários a definir."
            $table->string('mapa_url', 600)->nullable();      // link "incorporar" do Google Maps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contato_dados');
    }
};
