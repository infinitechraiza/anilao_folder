<?php
// Laravel Migration for Diving Blog Posts
// Run this in your Laravel project: php artisan make:migration create_diving_blog_posts_table

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('diving_blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->longText('content')->nullable();
            $table->enum('category', [
                'scuba-diving',
                'freediving', 
                'underwater-photography',
                'marine-life',
                'dive-sites',
                'diving-equipment',
                'diving-safety',
                'diving-courses'
            ]);
            $table->string('video_url')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->string('duration')->nullable();
            $table->integer('views')->default(0);
            $table->integer('likes')->default(0);
            $table->integer('comments_count')->default(0);
            $table->enum('status', ['published', 'draft', 'archived'])->default('draft');
            $table->timestamps();
            
            $table->index(['status', 'category']);
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('diving_blog_posts');
    }
};
