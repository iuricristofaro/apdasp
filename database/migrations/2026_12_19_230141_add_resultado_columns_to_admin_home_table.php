<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_home', function (Blueprint $table) {
            foreach (['mandante' => 100, 'placar' => 20, 'visitante' => 100, 'resultado' => 5] as $coluna => $tam) {
                if (! Schema::hasColumn('admin_home', $coluna)) {
                    $table->string($coluna, $tam)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('admin_home', function (Blueprint $table) {
            foreach (['mandante', 'placar', 'visitante', 'resultado'] as $coluna) {
                if (Schema::hasColumn('admin_home', $coluna)) {
                    $table->dropColumn($coluna);
                }
            }
        });
    }
};
