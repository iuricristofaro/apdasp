<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultados', function (Blueprint $t) {
            $t->id();
            $t->string('competicao', 150);
            $t->date('data');
            $t->string('mandante', 100)->nullable();
            $t->string('placar', 10)->nullable();
            $t->string('visitante', 100)->nullable();
            $t->string('resultado', 1)->nullable(); // V, E ou D
            $t->boolean('ativo')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultados');
    }
};
