<?php

namespace Tests\Unit;

use App\Support\YouTube;
use PHPUnit\Framework\TestCase;

class YouTubeTest extends TestCase
{
    public function test_supported_links_produce_a_privacy_enhanced_embed(): void
    {
        foreach ([
            'https://www.youtube.com/watch?v=abcdefghijk&feature=share',
            'https://m.youtube.com/watch?v=abcdefghijk',
            'https://music.youtube.com/watch?v=abcdefghijk',
            'https://youtu.be/abcdefghijk?si=example',
            'https://www.youtube.com/shorts/abcdefghijk',
            'https://www.youtube.com/live/abcdefghijk',
            'https://www.youtube.com/embed/abcdefghijk',
            'https://www.youtube-nocookie.com/embed/abcdefghijk?rel=0',
        ] as $url) {
            $this->assertSame('https://www.youtube-nocookie.com/embed/abcdefghijk?rel=0', YouTube::embedUrl($url), $url);
        }
    }

    public function test_empty_malformed_and_non_video_links_are_not_embedded(): void
    {
        foreach ([
            null,
            '',
            'not a URL',
            'javascript:alert(1)',
            'https://example.com/watch?v=abcdefghijk',
            'https://youtube.com.example.com/watch?v=abcdefghijk',
            'https://youtube.com@evil.example/watch?v=abcdefghijk',
            'https://evil.example@youtube.com/watch?v=abcdefghijk',
            'https://www.youtube.com/@channel',
            'https://www.youtube.com/playlist?list=abcdefghijk',
            'https://www.youtube.com/watch?v[]=abcdefghijk',
            'https://www.youtube.com/watch?v=too-short',
            'https://youtu.be/abcdefghijk/extra',
            'https://www.youtube.com/embed/abcdefghijk%22',
        ] as $url) {
            $this->assertNull(YouTube::embedUrl($url), $url ?? 'null');
        }
    }
}
