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
        Schema::create('tbl_equipe', function (Blueprint $table) {
            $table->integer('id_equipe', true);
            $table->string('nome_equipe', 50);
            $table->string('cargo_equipe', 50);
            $table->string('foto_equipe', 65);
            $table->integer('ordem_equipe')->default(0);
            $table->string('status_equipe', 10);
            $table->dateTime('data_criacao_equipe')->useCurrent();
            $table->dateTime('data_atualizacao_equipe')->useCurrentOnUpdate()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_equipe');
    }
};
