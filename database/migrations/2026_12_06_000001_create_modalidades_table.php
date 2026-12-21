<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modalidades', function (Blueprint $t) {
            $t->id();
            $t->string('nome', 100);
            $t->text('descricao')->nullable();
            $t->string('treinos', 150)->nullable();
            $t->string('local', 150)->nullable();
            $t->unsignedInteger('ordem')->default(0);
            $t->boolean('ativo')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modalidades');
    }
};
