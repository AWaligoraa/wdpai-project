<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Controller\AppController;

final class RecordingController extends AppController
{
    /** @var list<array{action: string, parameters: list<int|string>}> */
    public array $calls = [];

    public function index(): void
    {
        $this->calls[] = ['action' => 'index', 'parameters' => []];
    }

    public function show(int $id): void
    {
        $this->calls[] = ['action' => 'show', 'parameters' => [$id]];
    }

    public function showCrux(int $id, int $cruxId): void
    {
        $this->calls[] = ['action' => 'showCrux', 'parameters' => [$id, $cruxId]];
    }

    public function store(): void
    {
        $this->calls[] = ['action' => 'store', 'parameters' => []];
    }
}
