<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Registro único: contato de imprensa e arquivos do kit.
        Schema::create('imprensa_config', function (Blueprint $table) {
            $table->id();
            $table->string('responsavel')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('logotipo')->nullable();       // png, jpg, webp ou zip
            $table->string('apresentacao')->nullable();   // pdf
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imprensa_config');
    }
};
