<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_id', 36)->index(); // UUID cookie
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->enum('device_type', ['desktop', 'mobile', 'tablet'])->default('desktop');
            $table->string('browser', 50)->nullable();
            $table->string('browser_version', 20)->nullable();
            $table->string('os', 50)->nullable();
            $table->string('os_version', 20)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('language', 10)->nullable();
            $table->text('referrer_url')->nullable();
            $table->enum('referrer_source', ['google', 'facebook', 'instagram', 'tiktok', 'direct', 'referral', 'email'])->default('direct');
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 100)->nullable();
            $table->boolean('is_returning')->default(false);
            $table->timestamp('first_visit_at')->nullable();
            $table->timestamp('last_visit_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
            $table->index('referrer_source');
            $table->index('device_type');
            $table->index('country');
        });

        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_id', 36)->index();
            $table->string('session_id', 40)->index();
            $table->string('url', 500);
            $table->string('page_title', 255)->nullable();
            $table->unsignedInteger('time_on_page')->default(0);
            $table->timestamp('created_at')->nullable();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
        Schema::dropIfExists('visitors');
    }
};
