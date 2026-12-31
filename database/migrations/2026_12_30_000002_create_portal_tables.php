<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faq_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faq_category_id')->constrained()->cascadeOnDelete();
            $table->string('question');
            $table->string('slug')->unique();
            $table->longText('answer');
            $table->string('status', 20)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->unsignedBigInteger('helpful_yes')->default(0);
            $table->unsignedBigInteger('helpful_no')->default(0);
            $table->timestamps();
        });

        Schema::create('faq_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faq_id')->constrained()->cascadeOnDelete();
            $table->string('vote', 10); // yes | no
            $table->string('visitor_token', 64);
            $table->timestamps();
            $table->unique(['faq_id', 'visitor_token']);
        });

        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('degree', 30)->default('S1');
            $table->string('accreditation', 60)->default('S1 Unggul');
            $table->string('sks', 20)->default('144 SKS');
            $table->text('description');
            $table->longText('curriculum')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('icon')->default('devices');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Pengumuman Akademik');
            $table->text('excerpt');
            $table->longText('body');
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('institution_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Universitas Terbuka Nusantara');
            $table->string('tagline')->default('Portal Pendidikan Jarak Jauh');
            $table->string('rector_name');
            $table->string('rector_title');
            $table->text('rector_quote');
            $table->string('vision_title');
            $table->text('vision_text');
            $table->json('mission_items');
            $table->string('address');
            $table->string('email');
            $table->string('phone');
            $table->string('whatsapp');
            $table->string('hours_weekday');
            $table->string('hours_saturday');
            $table->string('accreditation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_profiles');
        Schema::dropIfExists('news');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('study_programs');
        Schema::dropIfExists('faq_feedback');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('faq_categories');
    }
};
