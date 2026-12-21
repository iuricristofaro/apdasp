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
        Schema::create('pedidos_associacao', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email');
            $table->string('whatsapp', 20);
            $table->date('data_nascimento');
            $table->string('cidade', 120);
            $table->string('interesse', 50);
            $table->boolean('aceita_estatuto')->default(false);
            $table->string('status', 20)->default('pendente');   // pendente | aprovado | recusado
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos_associacao');
    }
};
