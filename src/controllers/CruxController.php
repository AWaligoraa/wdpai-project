<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Crux;
use App\Model\CruxMedia;
use App\Model\Trail;
use App\Repository\CruxMediaRepository;
use App\Repository\CruxRepository;
use App\Repository\TrailRepository;
use App\Service\Translator;
use App\Service\UploadService;
use App\Service\YoutubeVideo;
use RuntimeException;
use Throwable;

final class CruxController extends AppController
{
    public function __construct(
        Translator $translator,
        private CruxRepository $cruxRepository,
        private CruxMediaRepository $mediaRepository,
        private TrailRepository $trailRepository,
        private UploadService $uploads,
        private YoutubeVideo $youtubeVideo,
    ) {
        parent::__construct($translator);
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
            'video' => $this->videoViewData($this->firstOfKind($media, CruxMedia::KIND_VIDEO)),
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
                'pageTitle' => $this->t('form.crux_new_title'),
                'trail' => $trail,
                'crux' => null,
                'form' => $this->emptyForm($this->cruxRepository->nextSortOrder($id)),
                'errors' => [],
                'mainImage' => null,
                'gallery' => [],
                'video' => null,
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
            null,
            null,
            null,
            null,
            $form['descriptionEn'] !== '' ? $form['descriptionEn'] : null,
        );

        try {
            $this->cruxRepository->save($crux);
            $this->storeUploadedMedia($crux, $form['name']);
            $this->storeYoutubeVideo($crux, $form);
            $this->syncLegacyPaths($crux);
        } catch (Throwable $exception) {
            if ($crux->getId() !== null) {
                $this->redirect('/trails/' . $id . '/cruxes/' . (int) $crux->getId() . '/edit');
            }

            $message = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : $this->t('error.crux_save');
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
            $video = $this->firstOfKind($media, CruxMedia::KIND_VIDEO);
            $this->render('crux-form', [
                'pageTitle' => $this->t('form.crux_edit_title'),
                'trail' => $trail,
                'crux' => $crux,
                'form' => $this->formFromCrux($crux, $video),
                'errors' => [],
                'mainImage' => $this->firstOfKind($media, CruxMedia::KIND_MAIN_IMAGE),
                'gallery' => $this->ofKind($media, CruxMedia::KIND_GALLERY_IMAGE),
                'video' => $video,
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
            $form['descriptionEn'] !== '' ? $form['descriptionEn'] : null,
        );

        try {
            $this->deleteSelectedMedia($cruxId);
            $this->cruxRepository->update($updated);
            $this->storeUploadedMedia($updated, $form['name']);
            $this->storeYoutubeVideo($updated, $form);
            $this->syncLegacyPaths($updated);
        } catch (Throwable $exception) {
            $message = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : $this->t('error.crux_update');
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
        return $this->cruxRepository->findOnTrail($trailId, $cruxId);
    }

    /**
     * @return array{name: string, description: string, descriptionEn: string, sortOrder: int, youtubeUrl: string, videoStart: string, videoEnd: string}
     */
    private function emptyForm(int $sortOrder): array
    {
        return [
            'name' => '',
            'description' => '',
            'descriptionEn' => '',
            'sortOrder' => $sortOrder,
            'youtubeUrl' => '',
            'videoStart' => '',
            'videoEnd' => '',
        ];
    }

    /**
     * @return array{name: string, description: string, descriptionEn: string, sortOrder: int, youtubeUrl: string, videoStart: string, videoEnd: string}
     */
    private function formFromCrux(Crux $crux, ?CruxMedia $video): array
    {
        $videoId = $video !== null ? $this->youtubeVideo->parseId($video->getPath()) : null;
        if ($videoId === null && $video !== null && preg_match('/^[A-Za-z0-9_-]{11}$/', $video->getPath()) === 1) {
            $videoId = $video->getPath();
        }

        return [
            'name' => $crux->getName(),
            'description' => (string) $crux->getDescription(),
            'descriptionEn' => (string) $crux->getDescriptionEn(),
            'sortOrder' => $crux->getSortOrder(),
            'youtubeUrl' => $videoId !== null ? $this->youtubeVideo->watchUrl($videoId) : '',
            'videoStart' => $this->youtubeVideo->formatTimestamp($video?->getStartSeconds()),
            'videoEnd' => $this->youtubeVideo->formatTimestamp($video?->getEndSeconds()),
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array{name: string, description: string, descriptionEn: string, sortOrder: int, youtubeUrl: string, videoStart: string, videoEnd: string}
     */
    private function readCruxForm(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
            'descriptionEn' => trim((string) ($input['descriptionEn'] ?? '')),
            'sortOrder' => (int) ($input['sortOrder'] ?? 1),
            'youtubeUrl' => trim((string) ($input['youtubeUrl'] ?? '')),
            'videoStart' => trim((string) ($input['videoStart'] ?? '')),
            'videoEnd' => trim((string) ($input['videoEnd'] ?? '')),
        ];
    }

    /**
     * @param array{name: string, description: string, descriptionEn: string, sortOrder: int, youtubeUrl: string, videoStart: string, videoEnd: string} $form
     * @return list<string>
     */
    private function validateCruxForm(array $form): array
    {
        $errors = [];

        if ($form['name'] === '' || mb_strlen($form['name']) > 150) {
            $errors[] = $this->t('error.crux_name');
        }

        if ($form['sortOrder'] < 1) {
            $errors[] = $this->t('error.crux_order');
        }

        if ($form['youtubeUrl'] === '') {
            if ($form['videoStart'] !== '' || $form['videoEnd'] !== '') {
                $errors[] = $this->t('error.youtube_required');
            }

            return $errors;
        }

        if ($this->youtubeVideo->parseId($form['youtubeUrl']) === null) {
            $errors[] = $this->t('error.youtube_invalid');
        }

        if (!$this->youtubeVideo->isValidTimestamp($form['videoStart'])) {
            $errors[] = $this->t('error.time_start');
        }

        if (!$this->youtubeVideo->isValidTimestamp($form['videoEnd'])) {
            $errors[] = $this->t('error.time_end');
        }

        $start = $this->youtubeVideo->parseTimestamp($form['videoStart']);
        $end = $this->youtubeVideo->parseTimestamp($form['videoEnd']);
        if ($start !== null && $end !== null && $end <= $start) {
            $errors[] = $this->t('error.time_order');
        }

        return $errors;
    }

    /** @param list<string> $errors */
    private function assertCsrf(array &$errors): void
    {
        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $errors[] = $this->t('error.csrf');
        }
    }

    /**
     * @param array{name: string, description: string, descriptionEn: string, sortOrder: int, youtubeUrl: string, videoStart: string, videoEnd: string} $form
     * @param list<string> $errors
     */
    private function renderCruxForm(
        Trail $trail,
        ?Crux $crux,
        array $form,
        array $errors,
    ): void {
        $media = $crux?->getId() !== null
            ? $this->mediaRepository->findByCruxId((int) $crux->getId())
            : [];

        $this->render('crux-form', [
            'pageTitle' => $crux === null ? $this->t('form.crux_new_title') : $this->t('form.crux_edit_title'),
            'trail' => $trail,
            'crux' => $crux,
            'form' => $form,
            'errors' => $errors,
            'mainImage' => $this->firstOfKind($media, CruxMedia::KIND_MAIN_IMAGE),
            'gallery' => $this->ofKind($media, CruxMedia::KIND_GALLERY_IMAGE),
            'video' => $this->firstOfKind($media, CruxMedia::KIND_VIDEO),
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
    }

    /**
     * @param array{name: string, description: string, descriptionEn: string, sortOrder: int, youtubeUrl: string, videoStart: string, videoEnd: string} $form
     */
    private function storeYoutubeVideo(Crux $crux, array $form): void
    {
        $cruxId = (int) $crux->getId();
        $existing = $this->mediaRepository->findVideo($cruxId);

        if ($form['youtubeUrl'] === '') {
            if ($existing !== null) {
                $this->uploads->deletePublicFile($existing->getPath());
                $this->mediaRepository->deleteVideo($cruxId);
            }

            return;
        }

        $videoId = $this->youtubeVideo->parseId($form['youtubeUrl']);
        if ($videoId === null) {
            throw new RuntimeException($this->t('error.youtube_invalid'));
        }

        if ($existing !== null) {
            $this->uploads->deletePublicFile($existing->getPath());
            $this->mediaRepository->deleteVideo($cruxId);
        }

        $this->mediaRepository->save(new CruxMedia(
            null,
            $cruxId,
            CruxMedia::KIND_VIDEO,
            $videoId,
            $crux->getName(),
            1,
            null,
            $this->youtubeVideo->parseTimestamp($form['videoStart']),
            $this->youtubeVideo->parseTimestamp($form['videoEnd']),
        ));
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
        $videoId = $video !== null ? $this->storedVideoId($video) : null;

        $updated = new Crux(
            $cruxId,
            $crux->getTrailId(),
            $crux->getName(),
            $crux->getDescription(),
            $crux->getSortOrder(),
            $mainImage?->getPath(),
            $videoId !== null ? $this->youtubeVideo->watchUrl($videoId, $video?->getStartSeconds()) : null,
            $crux->getCreatedAt(),
            $crux->getUpdatedAt(),
            $crux->getDescriptionEn(),
        );
        $this->cruxRepository->update($updated);
    }

    /**
     * @return array{embedUrl: string, watchUrl: string, startLabel: string, endLabel: string}|null
     */
    private function videoViewData(?CruxMedia $video): ?array
    {
        if ($video === null) {
            return null;
        }

        $videoId = $this->storedVideoId($video);
        if ($videoId === null) {
            return null;
        }

        return [
            'embedUrl' => $this->youtubeVideo->embedUrl(
                $videoId,
                $video->getStartSeconds(),
                $video->getEndSeconds(),
            ),
            'watchUrl' => $this->youtubeVideo->watchUrl($videoId, $video->getStartSeconds()),
            'startLabel' => $this->youtubeVideo->formatTimestamp($video->getStartSeconds()),
            'endLabel' => $this->youtubeVideo->formatTimestamp($video->getEndSeconds()),
        ];
    }

    private function storedVideoId(CruxMedia $video): ?string
    {
        $parsed = $this->youtubeVideo->parseId($video->getPath());
        if ($parsed !== null) {
            return $parsed;
        }

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $video->getPath()) === 1
            ? $video->getPath()
            : null;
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
            'pageTitle' => $this->t('not_found.title'),
        ]);
    }
}
