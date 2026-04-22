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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('descripcion');
            $table->string('imagen');
            $table->string('hover_image')->nullable();
            $table->string('tipo');
            $table->string('unidad')->nullable();
            $table->string('categoria');
            $table->string('subcategoria')->nullable();
            $table->string('rapidin')->nullable();
            $table->string('peso_pieza')->nullable();
            $table->string('peso_caja')->nullable();
            $table->string('temperatura')->nullable();
            $table->string('temperatura_transp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
