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
        Schema::table('media_items', function (Blueprint $table) {
            // File details
            $table->string('filename')->nullable()->after('file_path');
            $table->string('mime_type')->nullable()->after('filename');
            $table->bigInteger('file_size')->nullable()->after('mime_type'); // in bytes
            
            // Image specific
            $table->integer('width')->nullable()->after('file_size');
            $table->integer('height')->nullable()->after('width');
            
            // Additional info
            $table->string('alt_text')->nullable()->after('caption');
            $table->text('description')->nullable()->after('alt_text');
            $table->string('credit')->nullable()->after('description'); // photographer/source
            
            // Organization
            $table->string('folder')->default('uncategorized')->after('credit');
            $table->string('tags')->nullable()->after('folder'); // comma-separated tags
            
            // Usage tracking
            $table->integer('download_count')->default(0)->after('tags');
            $table->foreignId('uploaded_by')->nullable()->after('download_count')->constrained('users')->onDelete('set null');
            
            // Status
            $table->enum('status', ['active', 'archived'])->default('active')->after('uploaded_by');
            
            // Update type enum to include more options
            $table->dropColumn('type');
        });
        
        // Re-add type with more options
        Schema::table('media_items', function (Blueprint $table) {
            $table->enum('type', ['image', 'video', 'document', 'audio'])->default('image')->after('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('media_items', function (Blueprint $table) {
            $table->dropColumn([
                'filename',
                'mime_type',
                'file_size',
                'width',
                'height',
                'alt_text',
                'description',
                'credit',
                'folder',
                'tags',
                'download_count',
                'uploaded_by',
                'status',
            ]);
            
            $table->dropForeign(['uploaded_by']);
            $table->dropColumn('type');
        });
        
        // Re-add original type
        Schema::table('media_items', function (Blueprint $table) {
            $table->enum('type', ['image', 'video'])->default('image')->after('title');
        });
    }
};
