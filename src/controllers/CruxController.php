<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Crux;
use App\Model\CruxMedia;
use App\Repository\CruxMediaRepository;
use App\Repository\CruxRepository;
use App\Repository\TrailRepository;
use App\Service\UploadService;
use RuntimeException;
use Throwable;

final class CruxController extends AppController
{
    public function __construct(
        private CruxRepository $cruxRepository,
        private CruxMediaRepository $mediaRepository,
        private TrailRepository $trailRepository,
        private UploadService $uploads,
    ) {
    }

    public function showCrux(int $id, int $cruxId): void
    {
        $crux = $this->findOwnedCrux($id, $cruxId);
        if ($crux === null) {
            $this->renderNotFound();
            return;
        }

        $trail = $this->trailRepository->find($id);
        if ($trail === null) {
            $this->renderNotFound();
            return;
        }

        $media = $this->mediaRepository->findByCruxId($cruxId);

        $this->render('crux', [
            'pageTitle' => $crux->getName(),
            'trailId' => $id,
            'trail' => $trail,
            'crux' => $crux,
            'mainImage' => $this->firstOfKind($media, CruxMedia::KIND_MAIN_IMAGE),
            'gallery' => $this->ofKind($media, CruxMedia::KIND_GALLERY_IMAGE),
            'videos' => $this->ofKind($media, CruxMedia::KIND_VIDEO),
        ]);
    }

    public function create(int $id): void
    {
        $this->requireAdmin();

        $trail = $this->trailRepository->find($id);
        if ($trail === null) {
            $this->renderNotFound();
            return;
        }

        if (!$this->isPost()) {
            $this->render('crux-form', [
                'pageTitle' => 'Dodaj crux',
                'trail' => $trail,
                'crux' => null,
                'form' => [
                    'name' => '',
                    'description' => '',
                    'sortOrder' => $this->cruxRepository->nextSortOrder($id),
                ],
                'errors' => [],
                'mainImage' => null,
                'gallery' => [],
                'videos' => [],
            ]);
            return;
        }

        $form = $this->readCruxForm($_POST);
        $errors = $this->validateCruxForm($form);
        $this->assertCsrf($errors);

        if ($errors !== []) {
            $this->renderCruxForm($trail, null, $form, $errors);
            return;
        }

        $crux = new Crux(
            null,
            $id,
            $form['name'],
            $form['description'] !== '' ? $form['description'] : null,
            $form['sortOrder'],
        );

        try {
            $this->cruxRepository->save($crux);
            $this->storeUploadedMedia($crux, $form['name']);
            $this->syncLegacyPaths($crux);
        } catch (Throwable $exception) {
            if ($crux->getId() !== null) {
                $this->redirect('/trails/' . $id . '/cruxes/' . (int) $crux->getId() . '/edit');
            }

            $message = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Nie udało się zapisać cruxu.';
            $this->renderCruxForm($trail, null, $form, [$message]);
            return;
        }

        $this->redirect('/trails/' . $id . '/cruxes/' . (int) $crux->getId());
    }

    public function edit(int $id, int $cruxId): void
    {
        $this->requireAdmin();

        $trail = $this->trailRepository->find($id);
        $crux = $this->findOwnedCrux($id, $cruxId);
        if ($trail === null || $crux === null) {
            $this->renderNotFound();
            return;
        }

        if (!$this->isPost()) {
            $media = $this->mediaRepository->findByCruxId($cruxId);
            $this->render('crux-form', [
                'pageTitle' => 'Edytuj crux',
                'trail' => $trail,
                'crux' => $crux,
                'form' => [
                    'name' => $crux->getName(),
                    'description' => (string) $crux->getDescription(),
                    'sortOrder' => $crux->getSortOrder(),
                ],
                'errors' => [],
                'mainImage' => $this->firstOfKind($media, CruxMedia::KIND_MAIN_IMAGE),
                'gallery' => $this->ofKind($media, CruxMedia::KIND_GALLERY_IMAGE),
                'videos' => $this->ofKind($media, CruxMedia::KIND_VIDEO),
            ]);
            return;
        }

        $form = $this->readCruxForm($_POST);
        $errors = $this->validateCruxForm($form);
        $this->assertCsrf($errors);

        if ($errors !== []) {
            $this->renderCruxForm($trail, $crux, $form, $errors);
            return;
        }

        $updated = new Crux(
            $cruxId,
            $id,
            $form['name'],
            $form['description'] !== '' ? $form['description'] : null,
            $form['sortOrder'],
            $crux->getImagePath(),
            $crux->getVideoPath(),
            $crux->getCreatedAt(),
            $crux->getUpdatedAt(),
        );

        try {
            $this->deleteSelectedMedia($cruxId);
            $this->cruxRepository->update($updated);
            $this->storeUploadedMedia($updated, $form['name']);
            $this->syncLegacyPaths($updated);
        } catch (Throwable $exception) {
            $message = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Nie udało się zapisać zmian.';
            $this->renderCruxForm($trail, $crux, $form, [$message]);
            return;
        }

        $this->redirect('/trails/' . $id . '/cruxes/' . $cruxId);
    }

    public function delete(int $id, int $cruxId): void
    {
        $this->requireAdmin();

        $crux = $this->findOwnedCrux($id, $cruxId);
        if ($crux === null) {
            $this->renderNotFound();
            return;
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $this->renderNotFound();
            return;
        }

        foreach ($this->mediaRepository->findByCruxId($cruxId) as $media) {
            $this->uploads->deletePublicFile($media->getPath());
        }

        $this->uploads->deletePublicFile($crux->getImagePath());
        $this->uploads->deletePublicFile($crux->getVideoPath());
        $this->cruxRepository->delete($cruxId);

        $this->redirect('/trails/' . $id);
    }

    private function findOwnedCrux(int $trailId, int $cruxId): ?Crux
    {
        $crux = $this->cruxRepository->find($cruxId);

        if ($crux === null || $crux->getTrailId() !== $trailId) {
            return null;
        }

        return $crux;
    }

    /**
     * @param array<string, mixed> $input
     * @return array{name: string, description: string, sortOrder: int}
     */
    private function readCruxForm(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
            'sortOrder' => (int) ($input['sortOrder'] ?? 1),
        ];
    }

    /**
     * @param array{name: string, description: string, sortOrder: int} $form
     * @return list<string>
     */
    private function validateCruxForm(array $form): array
    {
        $errors = [];

        if ($form['name'] === '' || mb_strlen($form['name']) > 150) {
            $errors[] = 'Podaj nazwę cruxu (maksymalnie 150 znaków).';
        }

        if ($form['sortOrder'] < 1) {
            $errors[] = 'Kolejność cruxu musi być liczbą większą od zera.';
        }

        return $errors;
    }

    /** @param list<string> $errors */
    private function assertCsrf(array &$errors): void
    {
        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
        }
    }

    /**
     * @param array{name: string, description: string, sortOrder: int} $form
     * @param list<string> $errors
     */
    private function renderCruxForm(
        \App\Model\Trail $trail,
        ?Crux $crux,
        array $form,
        array $errors,
    ): void {
        $media = $crux?->getId() !== null
            ? $this->mediaRepository->findByCruxId((int) $crux->getId())
            : [];

        $this->render('crux-form', [
            'pageTitle' => $crux === null ? 'Dodaj crux' : 'Edytuj crux',
            'trail' => $trail,
            'crux' => $crux,
            'form' => $form,
            'errors' => $errors,
            'mainImage' => $this->firstOfKind($media, CruxMedia::KIND_MAIN_IMAGE),
            'gallery' => $this->ofKind($media, CruxMedia::KIND_GALLERY_IMAGE),
            'videos' => $this->ofKind($media, CruxMedia::KIND_VIDEO),
        ]);
    }

    private function storeUploadedMedia(Crux $crux, string $alt): void
    {
        $cruxId = (int) $crux->getId();
        $mainImage = $_FILES['mainImage'] ?? [];

        if (is_array($mainImage) && !$this->uploads->isEmpty($mainImage)) {
            $existing = $this->mediaRepository->findMainImage($cruxId);
            if ($existing !== null) {
                $this->uploads->deletePublicFile($existing->getPath());
                $this->mediaRepository->deleteMainImage($cruxId);
            }

            $path = $this->uploads->storeImage($mainImage, 'cruxes');
            $this->mediaRepository->save(new CruxMedia(
                null,
                $cruxId,
                CruxMedia::KIND_MAIN_IMAGE,
                $path,
                $alt,
            ));
        }

        $galleryFiles = $this->uploads->normalizeFiles($_FILES['gallery'] ?? []);
        foreach ($galleryFiles as $file) {
            if ($this->uploads->isEmpty($file)) {
                continue;
            }

            $path = $this->uploads->storeImage($file, 'cruxes');
            $this->mediaRepository->save(new CruxMedia(
                null,
                $cruxId,
                CruxMedia::KIND_GALLERY_IMAGE,
                $path,
                $alt,
                $this->mediaRepository->nextSortOrder($cruxId, CruxMedia::KIND_GALLERY_IMAGE),
            ));
        }

        $videoFiles = $this->uploads->normalizeFiles($_FILES['videos'] ?? []);
        foreach ($videoFiles as $file) {
            if ($this->uploads->isEmpty($file)) {
                continue;
            }

            $path = $this->uploads->storeVideo($file, 'cruxes');
            $this->mediaRepository->save(new CruxMedia(
                null,
                $cruxId,
                CruxMedia::KIND_VIDEO,
                $path,
                $alt,
                $this->mediaRepository->nextSortOrder($cruxId, CruxMedia::KIND_VIDEO),
            ));
        }
    }

    private function deleteSelectedMedia(int $cruxId): void
    {
        $selected = $_POST['deleteMedia'] ?? [];
        if (!is_array($selected)) {
            return;
        }

        foreach ($selected as $mediaId) {
            if (!ctype_digit((string) $mediaId)) {
                continue;
            }

            $media = $this->mediaRepository->find((int) $mediaId);
            if ($media === null || $media->getCruxId() !== $cruxId) {
                continue;
            }

            $this->uploads->deletePublicFile($media->getPath());
            $this->mediaRepository->delete((int) $media->getId());
        }
    }

    private function syncLegacyPaths(Crux $crux): void
    {
        $cruxId = (int) $crux->getId();
        $media = $this->mediaRepository->findByCruxId($cruxId);
        $mainImage = $this->firstOfKind($media, CruxMedia::KIND_MAIN_IMAGE);
        $video = $this->firstOfKind($media, CruxMedia::KIND_VIDEO);

        $updated = new Crux(
            $cruxId,
            $crux->getTrailId(),
            $crux->getName(),
            $crux->getDescription(),
            $crux->getSortOrder(),
            $mainImage?->getPath(),
            $video?->getPath(),
            $crux->getCreatedAt(),
            $crux->getUpdatedAt(),
        );
        $this->cruxRepository->update($updated);
    }

    /**
     * @param list<CruxMedia> $media
     * @return list<CruxMedia>
     */
    private function ofKind(array $media, string $kind): array
    {
        return array_values(array_filter(
            $media,
            static fn (CruxMedia $item): bool => $item->getKind() === $kind,
        ));
    }

    /** @param list<CruxMedia> $media */
    private function firstOfKind(array $media, string $kind): ?CruxMedia
    {
        foreach ($media as $item) {
            if ($item->getKind() === $kind) {
                return $item;
            }
        }

        return null;
    }

    private function renderNotFound(): void
    {
        http_response_code(404);
        $this->render('not-found', [
            'pageTitle' => 'Nie znaleziono strony',
        ]);
    }
}
