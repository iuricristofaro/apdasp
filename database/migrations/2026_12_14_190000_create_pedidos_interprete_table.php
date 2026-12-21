<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos_interprete', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->date('data_evento');
            $table->time('horario');
            $table->text('local_atividade');                         // local, tipo de atividade e duração
            $table->string('status', 20)->default('pendente');      // pendente | confirmado | realizado | cancelado
            $table->string('interprete')->nullable();               // quem foi escalado (uso interno)
            $table->text('anotacoes')->nullable();                  // uso interno da equipe
            $table->timestamps();

            $table->index('status');
            $table->index('data_evento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_interprete');
    }
};
