<?php

return [
    /*
     * YouTube playlist RSS is deliberately keyless: it is free and works
     * without a Google Cloud project. The playlist id is appended to the URL.
     */
    'youtube' => [
        'playlist_feed_url' => env('YOUTUBE_PLAYLIST_FEED_URL', 'https://www.youtube.com/feeds/videos.xml?playlist_id='),
        'timeout' => (int) env('YOUTUBE_FEED_TIMEOUT', 15),
        'connect_timeout' => (int) env('YOUTUBE_FEED_CONNECT_TIMEOUT', 5),
    ],

    /*
     * Local path to the static Kipanya Tell A Vision site that the admin
     * "Publish to site" action regenerates.
     */
    'video_hub_path' => env('VIDEO_HUB_PATH', base_path('../Kipanya Tell A Vision')),
];
