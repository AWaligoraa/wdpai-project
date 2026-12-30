<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Trail;
use App\Repository\CruxMediaRepository;
use App\Repository\CruxRepository;
use App\Repository\TrailRepository;
use App\Service\UploadService;
use App\ValueObject\Exposure;
use RuntimeException;
use Throwable;

final class TrailController extends AppController
{
    public function __construct(
        private TrailRepository $trailRepository,
        private CruxRepository $cruxRepository,
        private CruxMediaRepository $mediaRepository,
        private UploadService $uploads,
    ) {
    }

    public function index(): void
    {
        $filters = $this->readFilters($_GET);
        $trails = $this->trailRepository->filter($filters);

        $this->render('trails', [
            'pageTitle' => 'Szlaki',
            'trails' => $trails,
            'filters' => $filters,
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();

        if (!$this->isPost()) {
            $this->renderTrailForm(null, [], []);
            return;
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        $form = $this->readTrailForm($_POST);
        $errors = $this->validateTrailForm($form);

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
        }

        $photo = $_FILES['photo'] ?? [];
        $imagePath = null;

        if ($errors === [] && is_array($photo) && !$this->uploads->isEmpty($photo)) {
            try {
                $imagePath = $this->uploads->storeImage($photo, 'trails');
            } catch (RuntimeException $exception) {
                $errors[] = $exception->getMessage();
            }
        }

        if ($errors !== []) {
            $this->renderTrailForm(null, $form, $errors);
            return;
        }

        $trail = new Trail(
            null,
            $form['name'],
            $form['region'] !== '' ? $form['region'] : null,
            $form['description'] !== '' ? $form['description'] : null,
            $form['length'],
            $form['elevation'],
            $form['duration'],
            $form['exposure'],
            $form['technical'],
            $form['fitness'],
            $form['hut'],
            $imagePath,
            $form['name'],
        );

        try {
            $this->trailRepository->save($trail);
        } catch (Throwable) {
            $this->uploads->deletePublicFile($imagePath);
            $this->renderTrailForm(null, $form, ['Nie udało się zapisać szlaku. Spróbuj ponownie.']);
            return;
        }

        $this->redirect('/trails/' . (int) $trail->getId());
    }

    public function edit(int $id): void
    {
        $this->requireAdmin();

        $trail = $this->trailRepository->find($id);
        if ($trail === null) {
            http_response_code(404);
            $this->render('not-found', [
                'pageTitle' => 'Nie znaleziono strony',
            ]);
            return;
        }

        if (!$this->isPost()) {
            $this->renderTrailForm($trail, $this->formFromTrail($trail), []);
            return;
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        $form = $this->readTrailForm($_POST);
        $errors = $this->validateTrailForm($form);

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
        }

        $photo = $_FILES['photo'] ?? [];
        $imagePath = $trail->getImagePath();
        $imageAlt = $trail->getImageAlt() ?? $form['name'];
        $uploadedPath = null;

        if ($errors === [] && is_array($photo) && !$this->uploads->isEmpty($photo)) {
            try {
                $uploadedPath = $this->uploads->storeImage($photo, 'trails');
                $imagePath = $uploadedPath;
                $imageAlt = $form['name'];
            } catch (RuntimeException $exception) {
                $errors[] = $exception->getMessage();
            }
        }

        if ($errors !== []) {
            $this->renderTrailForm($trail, $form, $errors);
            return;
        }

        $updated = new Trail(
            $id,
            $form['name'],
            $form['region'] !== '' ? $form['region'] : null,
            $form['description'] !== '' ? $form['description'] : null,
            $form['length'],
            $form['elevation'],
            $form['duration'],
            $form['exposure'],
            $form['technical'],
            $form['fitness'],
            $form['hut'],
            $imagePath,
            $imageAlt,
            $trail->getCreatedAt(),
            $trail->getUpdatedAt(),
            $trail->getCruxCount(),
        );

        try {
            $this->trailRepository->update($updated);
        } catch (Throwable) {
            $this->uploads->deletePublicFile($uploadedPath);
            $this->renderTrailForm($trail, $form, ['Nie udało się zapisać zmian. Spróbuj ponownie.']);
            return;
        }

        if ($uploadedPath !== null) {
            $this->uploads->deletePublicFile($trail->getImagePath());
        }

        $this->redirect('/trails/' . $id);
    }

    public function show(int $id): void
    {
        $trail = $this->trailRepository->find($id);

        if ($trail === null) {
            http_response_code(404);
            $this->render('not-found', [
                'pageTitle' => 'Nie znaleziono strony',
            ]);
            return;
        }

        $cruxes = $this->cruxRepository->findByTrailId($id);

        $this->render('trail', [
            'pageTitle' => $trail->getName(),
            'trail' => $trail,
            'cruxes' => $cruxes,
        ]);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();

        $trail = $this->trailRepository->find($id);
        if ($trail === null) {
            http_response_code(404);
            $this->render('not-found', [
                'pageTitle' => 'Nie znaleziono strony',
            ]);
            return;
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $this->render('not-found', [
                'pageTitle' => 'Nie znaleziono strony',
            ]);
            return;
        }

        foreach ($this->cruxRepository->findByTrailId($id) as $crux) {
            $cruxId = (int) $crux->getId();
            foreach ($this->mediaRepository->findByCruxId($cruxId) as $media) {
                $this->uploads->deletePublicFile($media->getPath());
            }

            $this->uploads->deletePublicFile($crux->getImagePath());
            $this->uploads->deletePublicFile($crux->getVideoPath());
        }

        $this->uploads->deletePublicFile($trail->getImagePath());
        $this->trailRepository->delete($id);

        $this->redirect('/trails');
    }

    /**
     * @param array{
     *     name: string,
     *     region: string,
     *     description: string,
     *     length: float,
     *     elevation: int,
     *     duration: float|null,
     *     exposure: string,
     *     technical: int,
     *     fitness: int,
     *     hut: bool
     * } $form
     * @param list<string> $errors
     */
    private function renderTrailForm(?Trail $trail, array $form, array $errors): void
    {
        $this->render('trail-form', [
            'pageTitle' => $trail === null ? 'Dodaj szlak' : 'Edytuj szlak',
            'trail' => $trail,
            'form' => $form,
            'errors' => $errors,
        ]);
    }

    /**
     * @return array{
     *     name: string,
     *     region: string,
     *     description: string,
     *     length: float,
     *     elevation: int,
     *     duration: float|null,
     *     exposure: string,
     *     technical: int,
     *     fitness: int,
     *     hut: bool
     * }
     */
    private function formFromTrail(Trail $trail): array
    {
        return [
            'name' => $trail->getName(),
            'region' => (string) $trail->getRegion(),
            'description' => (string) $trail->getDescription(),
            'length' => $trail->getLengthKm(),
            'elevation' => $trail->getElevationM(),
            'duration' => $trail->getDurationHours(),
            'exposure' => $trail->getExposure(),
            'technical' => $trail->getTechnical(),
            'fitness' => $trail->getFitness(),
            'hut' => $trail->hasHut(),
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array{
     *     name: string,
     *     region: string,
     *     description: string,
     *     length: float,
     *     elevation: int,
     *     duration: float|null,
     *     exposure: string,
     *     technical: int,
     *     fitness: int,
     *     hut: bool
     * }
     */
    private function readTrailForm(array $input): array
    {
        $durationRaw = trim((string) ($input['duration'] ?? ''));

        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'region' => trim((string) ($input['region'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
            'length' => (float) ($input['length'] ?? 0),
            'elevation' => (int) ($input['elevation'] ?? 0),
            'duration' => $durationRaw === '' ? null : (float) $durationRaw,
            'exposure' => (string) ($input['exposure'] ?? ''),
            'technical' => (int) ($input['difficulty'] ?? 0),
            'fitness' => (int) ($input['fitness'] ?? 0),
            'hut' => isset($input['hut']) && (string) $input['hut'] === '1',
        ];
    }

    /**
     * @param array{
     *     name: string,
     *     region: string,
     *     description: string,
     *     length: float,
     *     elevation: int,
     *     duration: float|null,
     *     exposure: string,
     *     technical: int,
     *     fitness: int,
     *     hut: bool
     * } $form
     * @return list<string>
     */
    private function validateTrailForm(array $form): array
    {
        $errors = [];

        if ($form['name'] === '' || mb_strlen($form['name']) > 150) {
            $errors[] = 'Podaj nazwę szlaku (maksymalnie 150 znaków).';
        }

        if (mb_strlen($form['region']) > 100) {
            $errors[] = 'Region może mieć maksymalnie 100 znaków.';
        }

        if ($form['length'] < 0 || $form['length'] > 100) {
            $errors[] = 'Podaj długość szlaku w kilometrach.';
        }

        if ($form['elevation'] < 0 || $form['elevation'] > 5000) {
            $errors[] = 'Podaj przewyższenie w metrach.';
        }

        if ($form['duration'] !== null && ($form['duration'] < 0 || $form['duration'] > 99)) {
            $errors[] = 'Podaj poprawny czas przejścia.';
        }

        if (!in_array($form['exposure'], Exposure::ALLOWED, true)) {
            $errors[] = 'Wybierz poziom ekspozycji.';
        }

        if ($form['technical'] < 1 || $form['technical'] > 5) {
            $errors[] = 'Trudność techniczna musi być w zakresie 1–5.';
        }

        if ($form['fitness'] < 1 || $form['fitness'] > 5) {
            $errors[] = 'Wymagana kondycja musi być w zakresie 1–5.';
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $query
     * @return array{
     *     exposure: string|null,
     *     technical_min: int|null,
     *     technical_max: int|null,
     *     fitness_min: int|null,
     *     fitness_max: int|null,
     *     km_min: float|null,
     *     km_max: float|null,
     *     elevation_min: int|null,
     *     elevation_max: int|null,
     *     huts: bool
     * }
     */
    private function readFilters(array $query): array
    {
        $allowedExposure = ['niska', 'srednia', 'wysoka', 'skrajna'];
        $exposure = isset($query['exposure']) ? (string) $query['exposure'] : '';

        return [
            'exposure' => in_array($exposure, $allowedExposure, true) ? $exposure : null,
            'technical_min' => $this->optionalInt($query['technical_min'] ?? null, 1, 5),
            'technical_max' => $this->optionalInt($query['technical_max'] ?? null, 1, 5),
            'fitness_min' => $this->optionalInt($query['fitness_min'] ?? null, 1, 5),
            'fitness_max' => $this->optionalInt($query['fitness_max'] ?? null, 1, 5),
            'km_min' => $this->optionalFloat($query['km_min'] ?? null, 0, 100),
            'km_max' => $this->optionalFloat($query['km_max'] ?? null, 0, 100),
            'elevation_min' => $this->optionalInt($query['elevation_min'] ?? null, 0, 5000),
            'elevation_max' => $this->optionalInt($query['elevation_max'] ?? null, 0, 5000),
            'huts' => isset($query['huts']) && (string) $query['huts'] === '1',
        ];
    }

    private function optionalInt(mixed $value, int $min, int $max): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        $number = (int) $value;

        if ($number < $min || $number > $max) {
            return null;
        }

        return $number;
    }

    private function optionalFloat(mixed $value, float $min, float $max): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        $number = (float) $value;

        if ($number < $min || $number > $max) {
            return null;
        }

        return $number;
    }
}
