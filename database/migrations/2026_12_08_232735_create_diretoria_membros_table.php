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
        Schema::create('diretoria_membros', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cargo');                 // Presidente, Vice-presidente...
            $table->string('mandato', 20);           // 2024-2027
            $table->string('foto')->nullable();
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diretoria_membros');
    }
};
