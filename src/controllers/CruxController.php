<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\CruxRepository;

final class CruxController extends AppController
{
    public function __construct(private CruxRepository $cruxRepository)
    {
    }

    public function showCrux(int $id, int $cruxId): void
    {
        $crux = $this->cruxRepository->find($cruxId);

        if ($crux === null || $crux->getTrailId() !== $id) {
            http_response_code(404);
            $this->render('not-found', [
                'pageTitle' => 'Nie znaleziono strony',
            ]);
            return;
        }

        $this->render('crux', [
            'pageTitle' => $crux->getName(),
            'trailId' => $id,
            'crux' => $crux,
        ]);
    }
}
