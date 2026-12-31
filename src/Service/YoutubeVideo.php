<?php

declare(strict_types=1);

namespace App\Service;

final class YoutubeVideo
{
    private const MAX_SECONDS = 86_400;

    public function parseId(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        $parts = parse_url($url);
        if ($parts === false || empty($parts['host'])) {
            return null;
        }

        $host = strtolower((string) $parts['host']);
        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }

        $path = (string) ($parts['path'] ?? '');
        $videoId = null;

        if ($host === 'youtu.be') {
            $videoId = trim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'm.youtube.com', 'youtube-nocookie.com'], true)) {
            parse_str((string) ($parts['query'] ?? ''), $query);
            if (!empty($query['v']) && is_string($query['v'])) {
                $videoId = $query['v'];
            } elseif (preg_match('#^/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})#', $path, $matches) === 1) {
                $videoId = $matches[1];
            }
        }

        if ($videoId === null || preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) !== 1) {
            return null;
        }

        return $videoId;
    }

    public function parseTimestamp(string $value): ?int
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        if (preg_match('/^\d+$/', $value) === 1) {
            $seconds = (int) $value;
        } elseif (preg_match('/^(\d+):([0-5]?\d)$/', $value, $matches) === 1) {
            $seconds = ((int) $matches[1] * 60) + (int) $matches[2];
        } elseif (preg_match('/^(\d+):([0-5]?\d):([0-5]?\d)$/', $value, $matches) === 1) {
            $seconds = ((int) $matches[1] * 3600) + ((int) $matches[2] * 60) + (int) $matches[3];
        } else {
            return null;
        }

        if ($seconds < 0 || $seconds > self::MAX_SECONDS) {
            return null;
        }

        return $seconds;
    }

    public function isValidTimestamp(string $value): bool
    {
        return trim($value) === '' || $this->parseTimestamp($value) !== null;
    }

    public function formatTimestamp(?int $seconds): string
    {
        if ($seconds === null) {
            return '';
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $rest = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $rest);
        }

        return sprintf('%d:%02d', $minutes, $rest);
    }

    public function embedUrl(string $videoId, ?int $startSeconds, ?int $endSeconds): string
    {
        $query = ['rel' => '0'];
        if ($startSeconds !== null) {
            $query['start'] = $startSeconds;
        }
        if ($endSeconds !== null) {
            $query['end'] = $endSeconds;
        }

        return 'https://www.youtube-nocookie.com/embed/' . rawurlencode($videoId) . '?' . http_build_query($query);
    }

    public function watchUrl(string $videoId, ?int $startSeconds = null): string
    {
        $url = 'https://www.youtube.com/watch?v=' . rawurlencode($videoId);
        if ($startSeconds !== null && $startSeconds > 0) {
            $url .= '&t=' . $startSeconds . 's';
        }

        return $url;
    }
}
