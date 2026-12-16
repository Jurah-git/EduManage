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

    /**
     * Convertir une image stockee en Data URI.
     */
    public function dataUri(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        try {
            $isB2 = str_starts_with($path, 'b2:');

            $disk = Storage::disk($isB2 ? 'b2' : 'public');
            $file = $isB2 ? substr($path, 3) : $path;

            if (!$disk->exists($file)) {
                return null;
            }

            if ($disk->size($file) > 5 * 1024 * 1024) {
                return null;
            }

            $data = $disk->get($file);

            if (empty($data)) {
                return null;
            }

            $info = @getimagesizefromstring($data);
            $mime = $info['mime'] ?? null;

            if (!in_array($mime, [
                'image/png',
                'image/jpeg',
                'image/webp',
                'image/gif'
            ], true)) {
                return null;
            }

            return 'data:' . $mime . ';base64,' .
                base64_encode($data);

        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}