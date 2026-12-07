<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStorageService
{
    /**
     * Enregistrer une image sur Backblaze B2.
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $directory = trim($directory, '/');

        $path = $file->store($directory, 'b2');

        if (!$path) {
            throw new \RuntimeException(
                'Impossible d’enregistrer l’image sur Backblaze B2.'
            );
        }

        return 'b2:' . $path;
    }

    /**
     * Générer une URL d'affichage.
     */
    public function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        try {
            if (str_starts_with($path, 'b2:')) {
                return Storage::disk('b2')->temporaryUrl(
                    substr($path, 3),
                    now()->addMinutes(30)
                );
            }

            return Storage::disk('public')->url($path);

        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * Supprimer une image dans son stockage.
     */
    public function delete(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        try {
            if (str_starts_with($path, 'b2:')) {
                Storage::disk('b2')->delete(substr($path, 3));
            } else {
                Storage::disk('public')->delete($path);
            }

        } catch (\Throwable $e) {
            report($e);
        }
    }
}