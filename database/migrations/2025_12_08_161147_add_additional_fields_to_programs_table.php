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
        Schema::table('programs', function (Blueprint $table) {
            // Content fields
            $table->longText('content')->nullable()->after('description');
            $table->text('excerpt')->nullable()->after('description');
            $table->string('featured_image')->nullable()->after('content');
            
            // Program details
            $table->foreignId('category_id')->nullable()->after('slug')->constrained('categories')->onDelete('set null');
            $table->string('program_type')->nullable()->after('category_id'); // subsidi, pelatihan, bantuan_modal, dll
            $table->decimal('budget', 15, 2)->nullable()->after('program_type');
            $table->integer('target_beneficiaries')->nullable()->after('budget');
            $table->integer('current_beneficiaries')->default(0)->after('target_beneficiaries');
            
            // Requirements & Documents
            $table->text('requirements')->nullable()->after('registration_link');
            $table->text('documents_needed')->nullable()->after('requirements');
            
            // Contact & Location
            $table->string('contact_person')->nullable()->after('documents_needed');
            $table->string('contact_phone')->nullable()->after('contact_person');
            $table->string('contact_email')->nullable()->after('contact_phone');
            $table->string('location')->nullable()->after('contact_email');
            
            // SEO
            $table->string('seo_title', 60)->nullable()->after('location');
            $table->string('seo_description', 160)->nullable()->after('seo_title');
            $table->string('seo_keywords')->nullable()->after('seo_description');
            
            // Update status enum
            $table->enum('status', ['draft', 'published', 'ongoing', 'completed', 'cancelled'])->default('draft')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn([
                'content',
                'excerpt',
                'featured_image',
                'category_id',
                'program_type',
                'budget',
                'target_beneficiaries',
                'current_beneficiaries',
                'requirements',
                'documents_needed',
                'contact_person',
                'contact_phone',
                'contact_email',
                'location',
                'seo_title',
                'seo_description',
                'seo_keywords'
            ]);
        });
    }
};
