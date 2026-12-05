<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('post_images', function (Blueprint $table) {
            $table->enum('image_type', [
                'slider',
                'content',
                'gallery',
            ])
            ->default('slider')
            ->after('image');

            $table->index(['post_id', 'image_type']);
        });
    }

    public function down(): void
    {
        Schema::table('post_images', function (Blueprint $table) {
            $table->dropIndex(['post_id', 'image_type']);
            $table->dropColumn('image_type');
        });
    }
};