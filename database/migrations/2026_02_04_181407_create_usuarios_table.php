<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('lastName');
            $table->string('email')->unique(); // columna clave
            $table->string('password');
            $table->enum('rol', ['alumno', 'aspirante', 'maestro', 'administrador']);
            $table->string('NumeroTelefonico');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};

