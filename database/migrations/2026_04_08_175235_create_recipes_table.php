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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('ingredients')->nullable();
            $table->text('procedure')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('published')->default(false);
            $table->string('image')->nullable();
            $table->string('video_url')->nullable();
            $table->timestamps();
            /*$table->foreignId('recipe_category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();*/
            $table->unsignedBigInteger('recipe_category_id')->nullable();
            $table->foreign('recipe_category_id')
                ->references('id')
                ->on('recipe_categories')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
