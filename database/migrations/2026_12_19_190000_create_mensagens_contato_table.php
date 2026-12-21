<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensagens_contato', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->nullable();
            $table->string('whatsapp', 20)->nullable();   // só dígitos
            $table->string('assunto', 60);
            $table->text('mensagem');
            $table->timestamp('consentimento_em')->nullable();   // quando marcou "Concordo em informar meus dados..."
            $table->string('status', 20)->default('nova');       // nova | respondida | arquivada
            $table->text('anotacoes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensagens_contato');
    }
};
