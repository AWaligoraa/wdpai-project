<?php

declare(strict_types=1);

namespace App\Service;

use RuntimeException;

final class UploadService
{
    private const IMAGE_MAX_BYTES = 5_242_880;
    private const GPX_MAX_BYTES = 2_097_152;

    public function __construct(private Translator $translator)
    {
    }

    /** @var array<string, string> */
    private const IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * @param array<string, mixed> $file
     */
    public function storeImage(array $file, string $directory): string
    {
        return $this->store($file, $directory, self::IMAGE_TYPES, self::IMAGE_MAX_BYTES);
    }

    /**
     * @param array<string, mixed> $file
     */
    public function storeGpx(array $file, string $directory): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException($this->translator->get('upload.gpx_failed'));
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $originalName = strtolower((string) ($file['name'] ?? ''));
        $size = (int) ($file['size'] ?? 0);

        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            throw new RuntimeException($this->translator->get('upload.gpx_invalid'));
        }

        if (!str_ends_with($originalName, '.gpx')) {
            throw new RuntimeException($this->translator->get('upload.gpx_extension'));
        }

        if ($size <= 0 || $size > self::GPX_MAX_BYTES) {
            throw new RuntimeException($this->translator->get('upload.gpx_size'));
        }

        $contents = file_get_contents($tmpName);
        if ($contents === false || !str_contains($contents, '<gpx')) {
            throw new RuntimeException($this->translator->get('upload.gpx_content'));
        }

        $targetDir = dirname(__DIR__, 2) . '/public/uploads/' . $directory;
        if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            throw new RuntimeException($this->translator->get('upload.dir'));
        }

        $filename = bin2hex(random_bytes(16)) . '.gpx';
        $destination = $targetDir . '/' . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException($this->translator->get('upload.gpx_save'));
        }

        return '/uploads/' . $directory . '/' . $filename;
    }

    /**
     * @param array<string, mixed> $files
     * @return list<array<string, mixed>>
     */
    public function normalizeFiles(array $files): array
    {
        if (!isset($files['name'])) {
            return [];
        }

        if (!is_array($files['name'])) {
            return [$files];
        }

        $normalized = [];
        foreach ($files['name'] as $index => $name) {
            $normalized[] = [
                'name' => $name,
                'type' => $files['type'][$index] ?? '',
                'tmp_name' => $files['tmp_name'][$index] ?? '',
                'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$index] ?? 0,
            ];
        }

        return $normalized;
    }

    /**
     * @param array<string, mixed> $file
     */
    public function isEmpty(array $file): bool
    {
        return (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE;
    }

    public function deletePublicFile(?string $path): void
    {
        if ($path === null || !str_starts_with($path, '/uploads/')) {
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public' . $path;
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    /**
     * @param array<string, mixed> $file
     * @param array<string, string> $allowedTypes
     */
    private function store(array $file, string $directory, array $allowedTypes, int $maxBytes): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException($this->translator->get('upload.failed'));
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);

        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            throw new RuntimeException($this->translator->get('upload.invalid'));
        }

        if ($size <= 0 || $size > $maxBytes) {
            throw new RuntimeException($this->translator->get('upload.size'));
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpName);
        if ($mime === false || !isset($allowedTypes[$mime])) {
            throw new RuntimeException($this->translator->get('upload.type'));
        }

        $targetDir = dirname(__DIR__, 2) . '/public/uploads/' . $directory;
        if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            throw new RuntimeException($this->translator->get('upload.dir'));
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
        $destination = $targetDir . '/' . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException($this->translator->get('upload.save'));
        }

        return '/uploads/' . $directory . '/' . $filename;
    }
}
