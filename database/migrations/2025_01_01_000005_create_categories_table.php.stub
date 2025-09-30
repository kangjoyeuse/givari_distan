<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type')->nullable();
            $table->timestamps();
        });

        Schema::create('categoryables', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->morphs('categoryable');
            $table->primary(['category_id','categoryable_id','categoryable_type'], 'categoryables_pk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categoryables');
        Schema::dropIfExists('categories');
    }
};
