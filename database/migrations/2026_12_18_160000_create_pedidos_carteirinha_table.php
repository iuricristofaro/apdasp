<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos_carteirinha', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('matricula', 30)->nullable();
            $table->string('tipo', 20);                              // Primeira via | Renovação
            $table->string('foto')->nullable();                      // caminho no disco privado
            $table->string('status', 20)->default('pendente');      // pendente | em_producao | pronta | entregue | recusado
            $table->date('validade')->nullable();                    // preenchida pela equipe
            $table->text('anotacoes')->nullable();                   // uso interno
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_carteirinha');
    }
};
