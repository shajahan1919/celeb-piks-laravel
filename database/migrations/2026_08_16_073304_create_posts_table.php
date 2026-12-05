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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('subcategory_id')
                ->nullable()
                ->constrained('subcategories')
                ->nullOnDelete();

            $table->foreignId('author_id')
                ->nullable()
                ->constrained('authors')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title');

            $table->string('slug')
                ->unique();

            $table->text('excerpt')
                ->nullable();

            $table->longText('content')
                ->nullable();

            $table->string('featured_image')
                ->nullable();

            $table->string('featured_image_alt')
                ->nullable();

            $table->enum('post_type', [
                'article',
                'gallery',
                'video',
                'news',
                'external',
            ])->default('article');

            $table->enum('status', [
                'draft',
                'scheduled',
                'published',
                'archived',
            ])->default('draft');

            $table->timestamp('published_at')
                ->nullable();

            $table->boolean('is_featured')
                ->default(false);

            $table->boolean('is_trending')
                ->default(false);

            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('reading_time')
                ->default(1);

            $table->unsignedBigInteger('view_count')
                ->default(0);

            $table->string('seo_title')
                ->nullable();

            $table->text('seo_description')
                ->nullable();

            $table->string('seo_keywords')
                ->nullable();

            $table->string('canonical_url')
                ->nullable();

            $table->string('og_title')
                ->nullable();

            $table->text('og_description')
                ->nullable();

            $table->string('og_image')
                ->nullable();

            $table->string('twitter_title')
                ->nullable();

            $table->text('twitter_description')
                ->nullable();

            $table->string('twitter_image')
                ->nullable();

            $table->timestamps();

            $table->index([
                'status',
                'published_at',
            ]);

            $table->index([
                'is_featured',
                'status',
            ]);

            $table->index([
                'is_trending',
                'status',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};