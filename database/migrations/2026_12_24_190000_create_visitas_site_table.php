<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contador de visitas por dia e por página (rota nomeada). Não guarda IP, nem cookie, nem dados pessoais.
        Schema::create('visitas_site', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->string('pagina', 120);          // nome da rota, ex.: "tabela", "contato"
            $table->unsignedInteger('total')->default(0);

            $table->unique(['data', 'pagina']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas_site');
    }
};
