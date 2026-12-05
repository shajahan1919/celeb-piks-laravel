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
        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->string('section_type');

            $table->string('title')
                ->nullable();

            $table->text('description')
                ->nullable();

            $table->enum('content_source', [
                'manual',
                'latest',
                'featured',
                'trending',
                'category',
                'subcategory',
                'tag',
            ])->default('latest');

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->foreignId('subcategory_id')
                ->nullable()
                ->constrained('subcategories')
                ->nullOnDelete();

            $table->foreignId('tag_id')
                ->nullable()
                ->constrained('tags')
                ->nullOnDelete();

            $table->unsignedInteger('number_of_posts')
                ->default(5);

            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->boolean('is_active')
                ->default(true);

            $table->string('background_style')
                ->nullable();

            $table->json('configuration')
                ->nullable();

            $table->timestamps();

            $table->index([
                'is_active',
                'sort_order',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_sections');
    }
};