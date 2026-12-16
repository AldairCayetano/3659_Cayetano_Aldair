<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {

            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 100);
            $table->string('categoria', 80);
            $table->decimal('precio', 10, 2);
            $table->unsignedInteger('stock');
            $table->enum('estado', ['Activo', 'Inactivo'])
                ->default('Activo');
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
