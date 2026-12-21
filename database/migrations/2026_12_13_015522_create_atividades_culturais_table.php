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
        Schema::create('atividades_culturais', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('categoria', 20);          // Cultura | Lazer | Recreação
            $table->date('data');
            $table->time('hora')->nullable();
            $table->string('local')->nullable();
            $table->text('descricao')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atividades_culturais');
    }
};
