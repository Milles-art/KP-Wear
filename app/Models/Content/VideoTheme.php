<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoTheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function playlists(): HasMany
    {
        return $this->hasMany(VideoPlaylist::class)->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class)->orderByDesc('published_at');
    }
}
