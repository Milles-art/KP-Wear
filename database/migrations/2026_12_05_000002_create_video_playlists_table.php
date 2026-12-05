<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_playlists', function (Blueprint $table): void {
            $table->id();
            $table->string('youtube_id', 80)->unique();
            $table->string('title', 180);
            $table->foreignId('theme_id')->nullable()->constrained('video_themes')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_playlists');
    }
};
