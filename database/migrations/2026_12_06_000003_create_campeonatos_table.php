<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campeonatos', function (Blueprint $t) {
            $t->id();
            $t->string('nome', 150);
            $t->string('modalidade', 100)->nullable();
            $t->date('data');
            $t->string('hora', 20)->nullable();
            $t->string('local', 150)->nullable();
            $t->boolean('ativo')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campeonatos');
    }
};
