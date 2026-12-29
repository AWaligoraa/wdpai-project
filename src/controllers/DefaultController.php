<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\CruxRepository;
use App\Repository\TrailRepository;

final class DefaultController extends AppController
{
    public function __construct(
        private TrailRepository $trailRepository,
        private CruxRepository $cruxRepository,
    ) {
    }

    public function index(): void
    {
        $trails = $this->trailRepository->findAll();
        $featuredTrails = $this->trailRepository->findFeatured(3);
        $hutCount = 0;

        foreach ($trails as $trail) {
            if ($trail->hasHut()) {
                $hutCount++;
            }
        }

        $this->render('home', [
            'pageTitle' => 'Grań',
            'featuredTrails' => $featuredTrails,
            'trailCount' => count($trails),
            'cruxCount' => count($this->cruxRepository->findAll()),
            'hutCount' => $hutCount,
        ]);
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => 'Nie znaleziono strony',
        ]);
    }
}
