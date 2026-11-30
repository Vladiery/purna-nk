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
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('hero_label', 80)->nullable();
            $table->string('hero_title', 180)->nullable();
            $table->text('hero_text')->nullable();
            $table->string('hero_button', 100)->nullable();
            $table->text('hero_href')->nullable();
            $table->text('hero_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'hero_label',
                'hero_title',
                'hero_text',
                'hero_button',
                'hero_href',
                'hero_image',
            ]);
        });
    }
};
