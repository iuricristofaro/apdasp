<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos_apoio', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('assunto', 50);                          // Direitos, Saúde e benefícios...
            $table->text('mensagem');
            $table->string('status', 20)->default('pendente');      // pendente | atendimento | concluido
            $table->text('anotacoes')->nullable();                  // uso interno da equipe
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_apoio');
    }
};
