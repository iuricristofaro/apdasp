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
        Schema::table('users', function (Blueprint $table) {
            $table->string('image')->nullable()->after('email');
            $table->string('document')->nullable();
            $table->string('genre')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('date_of_birth')->nullable();
            $table->string('carga')->nullable();

            /** address */
            $table->string('cep')->nullable();
            $table->string('street')->nullable();
            $table->string('neighborhood')->nullable();
            $table->string('number')->nullable();
            $table->string('complement')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();

            /** contact */
            $table->string('telephone')->nullable();
            $table->string('mobile')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('image');
            $table->dropColumn('document');
            $table->dropColumn('genre');
            $table->dropColumn('civil_status');
            $table->dropColumn('date_of_birth');
            $table->dropColumn('carga');
            $table->dropColumn('cep');
            $table->dropColumn('neighborhood');
            $table->dropColumn('street');
            $table->dropColumn('number');
            $table->dropColumn('complement');
            $table->dropColumn('state');
            $table->dropColumn('telephone');
            $table->dropColumn('mobile');
        });
    }
};
