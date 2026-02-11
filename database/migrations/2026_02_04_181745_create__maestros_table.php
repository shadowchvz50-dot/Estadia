<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maestros', function (Blueprint $table) {
            $table->id('PK_Maestro');
            $table->string('maestrosName');
            $table->enum('status', ['activo', 'retirado']);
            $table->unsignedBigInteger('FK_Usuario');
            $table->timestamps();

            $table->foreign('FK_Usuario')
                  ->references('id')
                  ->on('usuarios')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maestros');
    }
};
