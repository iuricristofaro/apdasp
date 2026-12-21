<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos_calendario', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 120);
            $table->string('categoria', 20);               // futebol | social | cultura | associacao
            $table->date('data_inicio');
            $table->date('data_fim')->nullable();          // evento de vários dias
            $table->time('horario')->nullable();
            $table->string('local', 150)->nullable();
            $table->text('descricao')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'data_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos_calendario');
    }
};
