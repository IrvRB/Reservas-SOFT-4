<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class ArchivoService
{
    public function diskName(): string
    {
        return (string) config('services.upload_disk', 'local');
    }

    public function disk(): FilesystemAdapter
    {
        $disk = Storage::disk($this->diskName());

        if (! $disk instanceof FilesystemAdapter) {
            throw new \LogicException('El disco configurado no soporta URLs ni respuestas de archivo.');
        }

        return $disk;
    }

    public function put(string $key, string $contents, ?string $contentType = null): string
    {
        $options = $contentType === null ? [] : ['ContentType' => $contentType];

        $this->disk()->put($key, $contents, $options);

        return $key;
    }

    public function url(string $key): string
    {
        if ($this->diskName() === 's3') {
            return $this->disk()->temporaryUrl($key, now()->addMinutes(15));
        }

        return route('archivos.show', ['path' => $key]);
    }
}
