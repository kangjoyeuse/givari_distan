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
        // Add fields to pages table
        Schema::table('pages', function (Blueprint $table) {
            $table->text('excerpt')->nullable()->after('content');
            $table->string('template')->default('default')->after('excerpt');
            $table->string('featured_image')->nullable()->after('template');
            $table->integer('order')->default(0)->after('featured_image');
            $table->string('seo_title', 60)->nullable()->after('order');
            $table->string('seo_description', 160)->nullable()->after('seo_title');
            $table->string('seo_keywords')->nullable()->after('seo_description');
        });

        // Add fields to events table
        Schema::table('events', function (Blueprint $table) {
            $table->longText('content')->nullable()->after('description');
            $table->string('featured_image')->nullable()->after('content');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null')->after('featured_image');
            $table->integer('max_participants')->nullable()->after('location');
            $table->integer('registered_count')->default(0)->after('max_participants');
            $table->string('contact_person')->nullable()->after('registered_count');
            $table->string('contact_phone')->nullable()->after('contact_person');
            $table->string('seo_title', 60)->nullable()->after('contact_phone');
            $table->string('seo_description', 160)->nullable()->after('seo_title');
            $table->string('seo_keywords')->nullable()->after('seo_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['excerpt', 'template', 'featured_image', 'order', 'seo_title', 'seo_description', 'seo_keywords']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['content', 'featured_image', 'category_id', 'max_participants', 'registered_count', 'contact_person', 'contact_phone', 'seo_title', 'seo_description', 'seo_keywords']);
        });
    }
};
