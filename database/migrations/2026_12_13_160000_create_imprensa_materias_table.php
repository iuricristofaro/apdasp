<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imprensa_materias', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('veiculo', 50);          // Jornal / site, Rádio / TV...
            $table->date('data');
            $table->string('url')->nullable();      // link da matéria
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('data');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imprensa_materias');
    }
};
