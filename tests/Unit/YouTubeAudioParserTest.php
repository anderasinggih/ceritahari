<?php

namespace Tests\Unit;

use App\Services\Media\YouTubeAudioParser;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class YouTubeAudioParserTest extends TestCase
{
    public function test_extracts_video_id_from_standard_youtube_formats(): void
    {
        $this->assertSame('dQw4w9WgXcQ', YouTubeAudioParser::extractVideoId('https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=42s'));
        $this->assertSame('dQw4w9WgXcQ', YouTubeAudioParser::extractVideoId('https://youtu.be/dQw4w9WgXcQ?si=abc123'));
        $this->assertSame('dQw4w9WgXcQ', YouTubeAudioParser::extractVideoId('https://music.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', YouTubeAudioParser::extractVideoId('https://youtube.com/shorts/dQw4w9WgXcQ'));
        $this->assertNull(YouTubeAudioParser::extractVideoId(''));
    }

    public function test_rejects_invalid_youtube_url(): void
    {
        $this->expectException(InvalidArgumentException::class);
        YouTubeAudioParser::extractVideoId('https://example.com/not-youtube');
    }

    public function test_converts_and_splits_minutes_and_seconds(): void
    {
        $this->assertSame(95, YouTubeAudioParser::toStartSeconds(1, 35));
        $this->assertSame(['minutes' => 1, 'seconds' => 35], YouTubeAudioParser::splitSeconds(95));
    }
}
