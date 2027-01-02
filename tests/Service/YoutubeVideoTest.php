<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\YoutubeVideo;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class YoutubeVideoTest extends TestCase
{
    private YoutubeVideo $video;

    protected function setUp(): void
    {
        $this->video = new YoutubeVideo();
    }

    #[DataProvider('validUrls')]
    public function testParsesVideoIdFromSupportedUrls(string $url, string $expectedId): void
    {
        $this->assertSame($expectedId, $this->video->parseId($url));
    }

    #[DataProvider('invalidUrls')]
    public function testRejectsInvalidUrls(string $url): void
    {
        $this->assertNull($this->video->parseId($url));
    }

    #[DataProvider('validTimestamps')]
    public function testParsesTimestamps(string $value, int $expected): void
    {
        $this->assertSame($expected, $this->video->parseTimestamp($value));
        $this->assertTrue($this->video->isValidTimestamp($value));
    }

    #[DataProvider('invalidTimestamps')]
    public function testRejectsInvalidTimestamps(string $value): void
    {
        $this->assertNull($this->video->parseTimestamp($value));
        $this->assertFalse($this->video->isValidTimestamp($value));
    }

    public function testEmptyTimestampIsValidAndParsedAsNull(): void
    {
        $this->assertNull($this->video->parseTimestamp('  '));
        $this->assertTrue($this->video->isValidTimestamp(''));
    }

    public function testFormatsTimestamps(): void
    {
        $this->assertSame('', $this->video->formatTimestamp(null));
        $this->assertSame('1:23', $this->video->formatTimestamp(83));
        $this->assertSame('1:02:03', $this->video->formatTimestamp(3723));
    }

    public function testBuildsEmbedAndWatchUrls(): void
    {
        $this->assertSame(
            'https://www.youtube-nocookie.com/embed/dQw4w9wgGcQ?rel=0&start=83&end=130',
            $this->video->embedUrl('dQw4w9wgGcQ', 83, 130),
        );
        $this->assertSame(
            'https://www.youtube.com/watch?v=dQw4w9wgGcQ&t=83s',
            $this->video->watchUrl('dQw4w9wgGcQ', 83),
        );
        $this->assertSame(
            'https://www.youtube.com/watch?v=dQw4w9wgGcQ',
            $this->video->watchUrl('dQw4w9wgGcQ', 0),
        );
    }

    /** @return list<array{0: string, 1: string}> */
    public static function validUrls(): array
    {
        return [
            ['https://www.youtube.com/watch?v=dQw4w9wgGcQ', 'dQw4w9wgGcQ'],
            ['https://youtu.be/dQw4w9wgGcQ', 'dQw4w9wgGcQ'],
            ['https://www.youtube.com/embed/dQw4w9wgGcQ', 'dQw4w9wgGcQ'],
            ['https://www.youtube.com/shorts/dQw4w9wgGcQ', 'dQw4w9wgGcQ'],
            ['https://m.youtube.com/watch?v=dQw4w9wgGcQ', 'dQw4w9wgGcQ'],
            ['https://www.youtube-nocookie.com/embed/dQw4w9wgGcQ', 'dQw4w9wgGcQ'],
        ];
    }

    /** @return list<array{0: string}> */
    public static function invalidUrls(): array
    {
        return [
            [''],
            ['https://example.com/watch?v=dQw4w9wgGcQ'],
            ['https://www.youtube.com/watch?v=short'],
            ['not-a-url'],
        ];
    }

    /** @return list<array{0: string, 1: int}> */
    public static function validTimestamps(): array
    {
        return [
            ['83', 83],
            ['1:23', 83],
            ['1:02:03', 3723],
            ['0:05', 5],
        ];
    }

    /** @return list<array{0: string}> */
    public static function invalidTimestamps(): array
    {
        return [
            ['1:60'],
            ['1:02:60'],
            ['abc'],
            ['-1'],
            ['86401'],
        ];
    }
}
