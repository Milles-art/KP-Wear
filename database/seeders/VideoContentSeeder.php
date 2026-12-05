<?php

namespace Database\Seeders;

use App\Models\Content\VideoPlaylist;
use App\Models\Content\VideoTheme;
use Illuminate\Database\Seeder;

class VideoContentSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            ['slug' => 'kalamu', 'name' => 'Kalamu', 'sort_order' => 1],
            ['slug' => 'asilimia-10', 'name' => '10%', 'sort_order' => 2],
            ['slug' => 'watafutaji', 'name' => 'Watafutaji', 'sort_order' => 3],
            ['slug' => 'kaypee-joint', 'name' => 'KayPee Joint', 'sort_order' => 4],
            ['slug' => 'matukio', 'name' => 'Matukio & Ugeni', 'sort_order' => 5],
            ['slug' => 'fikra', 'name' => 'Fikra', 'sort_order' => 6],
        ];

        foreach ($themes as $theme) {
            VideoTheme::query()->firstOrCreate(
                ['slug' => $theme['slug']],
                [...$theme, 'is_active' => true],
            );
        }

        // Mappings are intentionally easy to change later from the admin panel:
        // only the obvious ones are seeded, the rest are left for the admin UI.
        $playlists = [
            ['youtube_id' => 'PLrMgmnSG0AG9eYTBBMOCN_0Y7f7_oZ2Nb', 'title' => 'KALAMU PODCAST', 'theme' => 'kalamu', 'sort_order' => 1],
            ['youtube_id' => 'PLdIw7uLfw9bA', 'title' => '10%', 'theme' => 'asilimia-10', 'sort_order' => 2],
            ['youtube_id' => 'PLrMgmnSG0AG-lCCYxadtHS0s99-mrYD6T', 'title' => 'KAYPEE MOTORS', 'theme' => 'kaypee-joint', 'sort_order' => 3],
            ['youtube_id' => 'PLrMgmnSG0AG_GtT_Ok2uRjZz9me0RWOJ6', 'title' => 'SIKONGE INAWEZEKANA', 'theme' => null, 'sort_order' => 4],
            ['youtube_id' => 'PLT8-Zi8VwyPs', 'title' => 'INNOVATION', 'theme' => null, 'sort_order' => 5],
            ['youtube_id' => 'PLrMgmnSG0AG-mLP4I6Fp_c0AGK3prrTyk', 'title' => 'KATUNIKA', 'theme' => null, 'sort_order' => 6],
            ['youtube_id' => 'PLrMgmnSG0AG9dWum2LG6B31nWnFQJAKoy', 'title' => 'WANAUME EPISODE 1', 'theme' => null, 'sort_order' => 7],
        ];

        foreach ($playlists as $playlist) {
            $themeId = $playlist['theme']
                ? VideoTheme::query()->where('slug', $playlist['theme'])->value('id')
                : null;

            VideoPlaylist::query()->firstOrCreate(
                ['youtube_id' => $playlist['youtube_id']],
                [
                    'title' => $playlist['title'],
                    'theme_id' => $themeId,
                    'is_active' => true,
                    'sort_order' => $playlist['sort_order'],
                ],
            );
        }
    }
}
