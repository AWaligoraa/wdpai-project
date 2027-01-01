<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\CruxRepository;
use App\Repository\TrailRepository;
use App\Service\Translator;

final class DefaultController extends AppController
{
    public function __construct(
        Translator $translator,
        private TrailRepository $trailRepository,
        private CruxRepository $cruxRepository,
    ) {
        parent::__construct($translator);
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
            'pageTitle' => $this->t('app.name'),
            'featuredTrails' => $featuredTrails,
            'trailCount' => count($trails),
            'cruxCount' => count($this->cruxRepository->findAll()),
            'hutCount' => $hutCount,
        ]);
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => $this->t('not_found.title'),
        ]);
    }
}
