<?php

namespace App\Services\Content;

use App\Integrations\YouTube\YouTubeFeedGateway;
use App\Models\Content\Video;
use App\Models\Content\VideoPlaylist;
use Illuminate\Support\Carbon;
use RuntimeException;
use Throwable;

final class VideoIngestionService
{
    public function __construct(private readonly YouTubeFeedGateway $feed) {}

    /**
     * @return array{created: int, updated: int, failed: int}
     */
    public function ingestPlaylist(VideoPlaylist $playlist): array
    {
        $items = $this->feed->fetchPlaylist($playlist->youtube_id);
        $created = 0;
        $updated = 0;

        foreach ($items as $item) {
            if (($item['youtube_id'] ?? '') === '') {
                continue;
            }

            $attributes = [
                'playlist_id' => $playlist->id,
                'title' => $item['title'] ?? $item['youtube_id'],
                'description' => $item['description'] ?? null,
                'published_at' => isset($item['published_at'])
                    ? Carbon::parse($item['published_at'])
                    : null,
                'thumbnail_url' => $item['thumbnail_url'] ?? null,
            ];

            $video = Video::query()->where('youtube_id', $item['youtube_id'])->first();

            if (! $video) {
                Video::query()->create(array_merge($attributes, [
                    'youtube_id' => $item['youtube_id'],
                    // Admin retagging wins; playlist mapping only sets the initial theme.
                    'theme_id' => $playlist->theme_id,
                ]));
                $created++;

                continue;
            }

            // Keep the theme untouched once set by an administrator.
            $video->fill($attributes)->save();
            $updated++;
        }

        $playlist->forceFill(['last_synced_at' => now()])->save();

        return ['created' => $created, 'updated' => $updated, 'failed' => 0];
    }

    /**
     * @return array{synced: int, created: int, updated: int, failed: int}
     */
    public function ingestAllActive(): array
    {
        $totals = ['synced' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0];

        VideoPlaylist::query()->where('is_active', true)->orderBy('sort_order')->each(function (VideoPlaylist $playlist) use (&$totals): void {
            try {
                $result = $this->ingestPlaylist($playlist);
                $totals['synced']++;
                $totals['created'] += $result['created'];
                $totals['updated'] += $result['updated'];
            } catch (Throwable $e) {
                $totals['failed']++;
                report(new RuntimeException(
                    "YouTube ingestion failed for playlist {$playlist->youtube_id}: {$e->getMessage()}",
                    0,
                    $e,
                ));
            }
        });

        return $totals;
    }
}
