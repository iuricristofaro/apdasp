<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cultura_atividades')) {
            return;
        }

        Schema::create('cultura_atividades', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('categoria', 20)->default('cultura');   // cultura | lazer | recreacao
            $table->date('data');
            $table->string('hora', 5)->nullable();                  // 18:00
            $table->string('local', 150)->nullable();
            $table->text('descricao')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['ativo', 'data']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cultura_atividades');
    }
};
