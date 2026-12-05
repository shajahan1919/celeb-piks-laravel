<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->text('quote_text')
                ->nullable()
                ->after('content');

            $table->string('quote_author')
                ->nullable()
                ->after('quote_text');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'quote_text',
                'quote_author',
            ]);
        });
    }
};