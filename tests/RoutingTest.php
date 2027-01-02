<?php

declare(strict_types=1);

namespace App\Tests;

use App\Routing;
use App\Service\Translator;
use App\Tests\Support\RecordingController;
use PHPUnit\Framework\TestCase;

final class RoutingTest extends TestCase
{
    private RecordingController $controller;
    private Routing $routing;

    protected function setUp(): void
    {
        $this->controller = new RecordingController(new Translator('pl'));
        $this->routing = new Routing();
        $this->routing->get('/trails', $this->controller, 'index');
        $this->routing->get('/trails/{id}', $this->controller, 'show');
        $this->routing->get('/trails/{id}/cruxes/{cruxId}', $this->controller, 'showCrux');
        $this->routing->post('/trails', $this->controller, 'store');
    }

    public function testDispatchesStaticGetRoute(): void
    {
        $this->assertTrue($this->routing->dispatch('GET', '/trails'));
        $this->assertSame(
            [['action' => 'index', 'parameters' => []]],
            $this->controller->calls,
        );
    }

    public function testDispatchesNumericRouteParameters(): void
    {
        $this->assertTrue($this->routing->dispatch('GET', '/trails/12/cruxes/3?ref=list'));
        $this->assertSame(
            [['action' => 'showCrux', 'parameters' => [12, 3]]],
            $this->controller->calls,
        );
    }

    public function testDoesNotMatchNonNumericParameter(): void
    {
        $this->assertFalse($this->routing->dispatch('GET', '/trails/new'));
        $this->assertSame([], $this->controller->calls);
    }

    public function testDoesNotMatchDifferentHttpMethod(): void
    {
        $this->assertFalse($this->routing->dispatch('POST', '/trails/1'));
        $this->assertTrue($this->routing->dispatch('POST', '/trails'));
        $this->assertSame(
            [['action' => 'store', 'parameters' => []]],
            $this->controller->calls,
        );
    }

    public function testReturnsFalseForUnknownPath(): void
    {
        $this->assertFalse($this->routing->dispatch('GET', '/missing'));
        $this->assertSame([], $this->controller->calls);
    }
}
