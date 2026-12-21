<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atletas', function (Blueprint $t) {
            $t->id();
            $t->string('nome', 100);
            $t->string('modalidade', 100)->nullable();
            $t->string('foto')->nullable();
            $t->unsignedInteger('ordem')->default(0);
            $t->boolean('ativo')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atletas');
    }
};
