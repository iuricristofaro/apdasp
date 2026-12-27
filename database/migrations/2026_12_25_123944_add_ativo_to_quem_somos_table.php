<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('quem_somos', 'ativo')) {
            Schema::table('quem_somos', function (Blueprint $table) {
                $table->boolean('ativo')->default(false)->after('cta_url');
            });

            // O registro que já existe passa a ser a versão exibida no site.
            DB::table('quem_somos')->orderBy('id')->limit(1)->update(['ativo' => true]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('quem_somos', 'ativo')) {
            Schema::table('quem_somos', function (Blueprint $table) {
                $table->dropColumn('ativo');
            });
        }
    }
};