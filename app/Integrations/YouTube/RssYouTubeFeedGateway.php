<?php

namespace App\Integrations\YouTube;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use SimpleXMLElement;
use Throwable;

final class RssYouTubeFeedGateway implements YouTubeFeedGateway
{
    private const ATOM_NS = 'http://www.w3.org/2005/Atom';
    private const YT_NS = 'http://www.youtube.com/xml/schemas/2015';
    private const MEDIA_NS = 'http://search.yahoo.com/mrss/';

    public function fetchPlaylist(string $playlistId): array
    {
        $response = Http::timeout((int) config('content.youtube.timeout', 15))
            ->connectTimeout((int) config('content.youtube.connect_timeout', 5))
            ->get(rtrim((string) config('content.youtube.playlist_feed_url'), '=').'='.$playlistId);

        if (! $response->successful()) {
            throw new RuntimeException("YouTube feed returned HTTP {$response->status()} for playlist {$playlistId}.");
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($response->body());
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $xml instanceof SimpleXMLElement) {
            throw new RuntimeException("YouTube feed for playlist {$playlistId} could not be parsed.");
        }

        return $this->entries($xml);
    }

    /**
     * @return array<int, array{
     *     youtube_id: string,
     *     title: string,
     *     description: ?string,
     *     published_at: ?string,
     *     thumbnail_url: ?string
     * }>
     */
    private function entries(SimpleXMLElement $xml): array
    {
        $this->registerNamespaces($xml);
        $items = [];

        foreach ($xml->xpath('//atom:entry') ?: [] as $entry) {
            $this->registerNamespaces($entry);

            $videoId = $this->first($entry, './yt:videoId');
            if ($videoId === null || $videoId === '') {
                continue;
            }

            $thumbnail = $this->first($entry, './media:group/media:thumbnail/@url');
            $description = $this->first($entry, './media:group/media:description')
                ?? $this->first($entry, './atom:content');

            if ($description !== null) {
                $description = trim(strip_tags($description));
                if ($description === '') {
                    $description = null;
                }
            }

            $items[] = [
                'youtube_id' => $videoId,
                'title' => $this->first($entry, './atom:title') ?? $videoId,
                'description' => $description,
                'published_at' => $this->first($entry, './atom:published'),
                'thumbnail_url' => $thumbnail,
            ];
        }

        return $items;
    }

    private function registerNamespaces(SimpleXMLElement $element): void
    {
        $element->registerXPathNamespace('atom', self::ATOM_NS);
        $element->registerXPathNamespace('yt', self::YT_NS);
        $element->registerXPathNamespace('media', self::MEDIA_NS);
    }

    private function first(SimpleXMLElement $element, string $path): ?string
    {
        try {
            $result = $element->xpath($path);
        } catch (Throwable) {
            return null;
        }

        if ($result === [] || $result === false) {
            return null;
        }

        return trim((string) $result[0]);
    }
}
