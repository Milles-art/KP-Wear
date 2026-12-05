<?php

namespace App\Integrations\YouTube;

interface YouTubeFeedGateway
{
    /**
     * @return array<int, array{
     *     youtube_id: string,
     *     title: string,
     *     description: ?string,
     *     published_at: ?string,
     *     thumbnail_url: ?string
     * }>
     */
    public function fetchPlaylist(string $playlistId): array;
}
