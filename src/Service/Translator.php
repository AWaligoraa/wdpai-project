<?php

declare(strict_types=1);

namespace App\Service;

final class Translator
{
    public const DEFAULT_LOCALE = 'pl';

    /** @var list<string> */
    public const LOCALES = ['pl', 'en'];

    /** @var array<string, string> */
    private array $messages;

    public function __construct(private string $locale)
    {
        if (!in_array($this->locale, self::LOCALES, true)) {
            $this->locale = self::DEFAULT_LOCALE;
        }

        $path = dirname(__DIR__, 2) . '/lang/' . $this->locale . '.php';
        $messages = is_file($path) ? require $path : [];
        $this->messages = is_array($messages) ? $messages : [];
    }

    public function locale(): string
    {
        return $this->locale;
    }

    /**
     * @param array<string, string|int|float> $replace
     */
    public function get(string $key, array $replace = []): string
    {
        $message = $this->messages[$key] ?? $key;

        foreach ($replace as $name => $value) {
            $message = str_replace('{' . $name . '}', (string) $value, $message);
        }

        return $message;
    }

    public function plural(string $base, int $count): string
    {
        if ($this->locale === 'pl') {
            $mod10 = $count % 10;
            $mod100 = $count % 100;

            if ($count === 1) {
                $suffix = 'one';
            } elseif ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) {
                $suffix = 'few';
            } else {
                $suffix = 'many';
            }
        } else {
            $suffix = $count === 1 ? 'one' : 'many';
        }

        return $this->get($base . '.' . $suffix, ['count' => $count]);
    }

    public function formatNumber(float|int $value): string
    {
        $formatted = rtrim(rtrim(number_format((float) $value, 1, '.', ''), '0'), '.');

        return $this->locale === 'pl'
            ? str_replace('.', ',', $formatted)
            : $formatted;
    }

    /**
     * @return array<string, string>
     */
    public function jsMessages(): array
    {
        $keys = [
            'js.email',
            'js.password_length',
            'js.name',
            'js.password_mismatch',
            'js.trail_name',
            'js.trail_length',
            'js.trail_elevation',
            'js.trail_technical',
            'js.trail_fitness',
            'js.gpx_extension',
            'js.crux_name',
            'js.crux_order',
            'js.youtube_required',
            'js.youtube_invalid',
            'js.time_start',
            'js.time_end',
            'js.time_order',
            'js.filter_range',
            'js.filter_technical',
            'js.filter_fitness',
            'js.filter_length',
            'js.filter_elevation',
            'js.filter_loading',
            'js.filter_error',
            'js.filter_empty',
            'js.theme_dark',
            'js.theme_light',
        ];

        $messages = [];
        foreach ($keys as $key) {
            $messages[$key] = $this->get($key);
        }

        foreach (['trails.count', 'trails.crux_count'] as $base) {
            foreach (['one', 'few', 'many'] as $suffix) {
                $messages[$base . '.' . $suffix] = $this->get($base . '.' . $suffix);
            }
        }

        return $messages;
    }
}
