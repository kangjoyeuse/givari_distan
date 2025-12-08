<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, change the enum column to allow all values
        DB::statement("ALTER TABLE posts MODIFY COLUMN type ENUM('news', 'article', 'berita', 'artikel', 'pengumuman') DEFAULT 'berita'");
        
        // Then update existing data
        DB::table('posts')->where('type', 'news')->update(['type' => 'berita']);
        DB::table('posts')->where('type', 'article')->update(['type' => 'artikel']);
        
        // Finally, remove old enum values
        DB::statement("ALTER TABLE posts MODIFY COLUMN type ENUM('berita', 'artikel', 'pengumuman') DEFAULT 'berita'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert data
        DB::table('posts')->where('type', 'berita')->update(['type' => 'news']);
        DB::table('posts')->where('type', 'artikel')->update(['type' => 'article']);
        
        // Revert the enum column
        DB::statement("ALTER TABLE posts MODIFY COLUMN type ENUM('news', 'article') DEFAULT 'news'");
    }
};
