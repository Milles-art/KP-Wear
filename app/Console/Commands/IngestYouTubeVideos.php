<?php

namespace App\Console\Commands;

use App\Models\Content\VideoPlaylist;
use App\Services\Content\VideoIngestionService;
use Illuminate\Console\Command;
use Throwable;

class IngestYouTubeVideos extends Command
{
    protected $signature = 'kipanya:ingest-youtube-videos {--playlist= : Only sync one YouTube playlist id.}';

    protected $description = 'Sync videos from the active YouTube theme playlists into the content catalogue.';

    public function handle(VideoIngestionService $ingestion): int
    {
        $playlistId = $this->option('playlist');

        if (is_string($playlistId) && $playlistId !== '') {
            $playlist = VideoPlaylist::query()->where('youtube_id', $playlistId)->first();

            if (! $playlist) {
                $this->error("No configured playlist with id {$playlistId}.");

                return self::FAILURE;
            }

            try {
                $result = $ingestion->ingestPlaylist($playlist);
            } catch (Throwable $e) {
                $this->error("Failed: {$e->getMessage()}");

                return self::FAILURE;
            }

            $this->info("Synced {$playlist->title}: {$result['created']} new, {$result['updated']} updated.");

            return self::SUCCESS;
        }

        $result = $ingestion->ingestAllActive();

        $this->info("Synced {$result['synced']} playlist(s): {$result['created']} new, {$result['updated']} updated, {$result['failed']} failed.");

        return $result['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
