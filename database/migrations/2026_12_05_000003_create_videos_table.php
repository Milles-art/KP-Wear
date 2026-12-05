<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table): void {
            $table->id();
            $table->string('youtube_id', 40)->unique();
            $table->foreignId('playlist_id')->nullable()->constrained('video_playlists')->nullOnDelete();
            $table->foreignId('theme_id')->nullable()->constrained('video_themes')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedBigInteger('view_count')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['theme_id', 'published_at']);
            $table->index('playlist_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
