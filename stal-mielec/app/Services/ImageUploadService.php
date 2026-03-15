<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    private const MAX_SIZE_KB = 2048;
    private const MAX_DIMENSION = 2000;
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Validate and store an uploaded image.
     * Returns the storage path relative to disk root.
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $this->validateFile($file);

        // Generate a cryptographically random filename — never trust the original name
        $extension = strtolower($file->getClientOriginalExtension());
        $filename  = Str::random(40) . '.' . $extension;

        // Store in the 'public' disk (storage/app/public)
        $path = $file->storeAs($directory, $filename, 'public');

        if ($path === false) {
            throw new \RuntimeException('File could not be stored.');
        }

        return $path;
    }

    /**
     * Delete an existing image by path.
     */
    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function validateFile(UploadedFile $file): void
    {
        // Check MIME type (do NOT trust the extension alone)
        if (!in_array($file->getMimeType(), self::ALLOWED_MIMES, true)) {
            throw new \InvalidArgumentException(
                'Niedozwolony typ pliku. Dozwolone: JPG, PNG, WebP.'
            );
        }

        // Check extension
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            throw new \InvalidArgumentException(
                'Niedozwolone rozszerzenie pliku.'
            );
        }

        // Check file size (2 MB)
        if ($file->getSize() > self::MAX_SIZE_KB * 1024) {
            throw new \InvalidArgumentException(
                'Plik jest zbyt duży. Maksymalny rozmiar: 2 MB.'
            );
        }

        // Check image dimensions using GD (prevents billion-laugh pixel-bomb attacks)
        $imageInfo = @getimagesize($file->getRealPath());
        if ($imageInfo === false) {
            throw new \InvalidArgumentException(
                'Plik nie jest prawidłowym obrazem.'
            );
        }

        [$width, $height] = $imageInfo;
        if ($width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) {
            throw new \InvalidArgumentException(
                'Obraz jest zbyt duży. Maksymalne wymiary: ' . self::MAX_DIMENSION . 'x' . self::MAX_DIMENSION . ' px.'
            );
        }
    }
}
