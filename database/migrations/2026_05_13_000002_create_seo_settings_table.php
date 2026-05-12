<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed defaults
        $defaults = [
            'site_title' => config('app.name'),
            'meta_description' => '',
            'meta_keywords' => '',
            'og_image' => '',
            'google_analytics_id' => '',
            'facebook_pixel_id' => '',
            'tiktok_pixel_id' => '',
        ];

        foreach ($defaults as $key => $value) {
            \DB::table('seo_settings')->insert([
                'key' => $key,
                'value' => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
    }
};
