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
        Schema::table('slides', function (Blueprint $table) {
            $table->dropColumn(['image_480', 'image_768', 'image_1024', 'image_1400', 'active']);
            $table->string('link')->nullable()->after('original_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slides', function (Blueprint $table) {
            $table->dropColumn('link');
            $table->string('image_480')->nullable();
            $table->string('image_768')->nullable();
            $table->string('image_1024')->nullable();
            $table->string('image_1400')->nullable();
            $table->boolean('active')->default(true);
        });
    }
};
