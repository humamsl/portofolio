<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            // Identitas
            $table->string('full_name');
            $table->string('display_name');
            $table->string('profession');
            $table->string('handle')->nullable();
            $table->string('status_text')->nullable();
            // Hero
            $table->string('headline');
            $table->string('quote')->nullable();
            $table->text('short_description');
            $table->string('cv_button_text')->nullable();
            $table->string('cv_download_name')->nullable();
            $table->string('cta_text')->nullable();
            $table->string('cta_url')->nullable();
            $table->string('contact_button_text')->nullable();
            // About
            $table->string('about_title');
            $table->text('about_description');
            $table->text('biography')->nullable();
            $table->string('tagline')->nullable();
            // Informasi profesional
            $table->string('location')->nullable();
            $table->string('availability')->nullable();
            $table->string('languages')->nullable();
            // Kontak
            $table->string('email')->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->text('address')->nullable();
            // Media
            $table->foreignId('avatar_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->foreignId('quote_image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->foreignId('cv_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('profile_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->string('value', 20);
            $table->string('suffix', 20)->nullable();
            $table->string('label');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->string('url');
            $table->string('icon', 60);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('profile_stats');
        Schema::dropIfExists('profiles');
    }
};
