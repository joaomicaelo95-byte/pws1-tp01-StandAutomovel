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
        Schema::create('viaturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marca_id')->constrained()->restrictOnDelete();
            $table->string('modelo', 80);
            $table->string('combustivel', 20)->index();
            $table->unsignedMediumInteger('quilometros');
            $table->unsignedMediumInteger('preco');
            $table->date('data_matricula');
            $table->text('descricao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viaturas');
    }
};
