<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\Translator;
use PHPUnit\Framework\TestCase;

final class TranslatorTest extends TestCase
{
    public function testFallsBackToPolishForUnknownLocale(): void
    {
        $translator = new Translator('de');

        $this->assertSame('pl', $translator->locale());
        $this->assertSame('Strona główna', $translator->get('nav.home'));
    }

    public function testReturnsEnglishCatalogValue(): void
    {
        $translator = new Translator('en');

        $this->assertSame('en', $translator->locale());
        $this->assertSame('Home', $translator->get('nav.home'));
        $this->assertSame('Shelter', $translator->get('trail.hut'));
    }

    public function testReturnsKeyWhenMessageIsMissing(): void
    {
        $translator = new Translator('pl');

        $this->assertSame('missing.key', $translator->get('missing.key'));
    }

    public function testReplacesPlaceholders(): void
    {
        $translator = new Translator('pl');

        $this->assertSame(
            'Minimalna wartość długość nie może być większa od maksymalnej.',
            $translator->get('error.filter_range', ['label' => 'długość']),
        );
    }

    public function testPolishPluralForms(): void
    {
        $translator = new Translator('pl');

        $this->assertSame('1 szlak', $translator->plural('trails.count', 1));
        $this->assertSame('2 szlaki', $translator->plural('trails.count', 2));
        $this->assertSame('5 szlaków', $translator->plural('trails.count', 5));
        $this->assertSame('12 szlaków', $translator->plural('trails.count', 12));
        $this->assertSame('22 szlaki', $translator->plural('trails.count', 22));
    }

    public function testEnglishPluralForms(): void
    {
        $translator = new Translator('en');

        $this->assertSame('1 trail', $translator->plural('trails.count', 1));
        $this->assertSame('2 trails', $translator->plural('trails.count', 2));
        $this->assertSame('5 trails', $translator->plural('trails.count', 5));
    }

    public function testFormatsNumbersForLocale(): void
    {
        $polish = new Translator('pl');
        $english = new Translator('en');

        $this->assertSame('23,5', $polish->formatNumber(23.5));
        $this->assertSame('16', $polish->formatNumber(16.0));
        $this->assertSame('23.5', $english->formatNumber(23.5));
        $this->assertSame('16', $english->formatNumber(16.0));
    }

    public function testCatalogsShareTheSameKeys(): void
    {
        $polish = require dirname(__DIR__, 2) . '/lang/pl.php';
        $english = require dirname(__DIR__, 2) . '/lang/en.php';

        $this->assertIsArray($polish);
        $this->assertIsArray($english);
        $this->assertSame(array_keys($polish), array_keys($english));
    }

    public function testJsMessagesContainFilterCopy(): void
    {
        $translator = new Translator('en');
        $messages = $translator->jsMessages();

        $this->assertSame('Enter a valid email address.', $messages['js.email']);
        $this->assertSame('{count} trail', $messages['trails.count.one']);
        $this->assertArrayHasKey('js.filter_loading', $messages);
    }
}
