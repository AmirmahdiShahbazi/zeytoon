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
        Schema::create('restaurant_settings', function (Blueprint $table) {
            $table->id();
            $table->string('restaurant_name')->default('رستوران نمونه');
            $table->string('tagline')->nullable();
            $table->string('logo')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('opening_hours')->nullable();
            $table->string('map_url')->nullable();
            $table->json('social_links')->nullable();

            // رنگ‌های قابل شخصی‌سازی (پیش‌فرض پالت زیتون)
            $table->string('primary_color', 20)->default('#293D2F');
            $table->string('secondary_color', 20)->default('#C87955');
            $table->string('background_color', 20)->default('#F7F5EF');

            // محتوای بخش معرفی اصلی و درباره ما
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('about_title')->nullable();
            $table->text('about_description')->nullable();
            $table->string('about_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_settings');
    }
};
