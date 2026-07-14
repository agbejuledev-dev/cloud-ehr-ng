<?php

declare(strict_types=1);

namespace App\Services\Security;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class SecureUploadService
{
    /**
     * @param  array<string, string>  $mimeExtensions
     * @return array{path: string, mime_type: string, original_name: string, size_bytes: int}
     */
    public function storePrivate(
        UploadedFile $file,
        string $directory,
        array $mimeExtensions,
        int $maxKilobytes,
    ): array {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'file' => 'The uploaded file could not be processed safely.',
            ]);
        }

        $sizeBytes = (int) ($file->getSize() ?: 0);

        if ($sizeBytes < 1 || $sizeBytes > ($maxKilobytes * 1024)) {
            throw ValidationException::withMessages([
                'file' => 'The uploaded file exceeds the permitted size.',
            ]);
        }

        $mimeType = $this->detectedMimeType($file);
        $extension = $mimeExtensions[$mimeType] ?? null;

        if (! is_string($extension)) {
            throw ValidationException::withMessages([
                'file' => 'The uploaded file content does not match an approved file type.',
            ]);
        }

        $filename = Str::lower((string) Str::ulid()).'.'.$extension;
        $path = Storage::disk('local')->putFileAs(
            trim($directory, '/'),
            $file,
            $filename,
        );

        if (! is_string($path) || $path === '') {
            throw ValidationException::withMessages([
                'file' => 'The uploaded file could not be stored securely.',
            ]);
        }

        return [
            'path' => $path,
            'mime_type' => $mimeType,
            'original_name' => $this->sanitiseOriginalName($file->getClientOriginalName()),
            'size_bytes' => $sizeBytes,
        ];
    }

    private function detectedMimeType(UploadedFile $file): string
    {
        $path = $file->getRealPath();

        if (! is_string($path) || ! is_file($path)) {
            return 'application/octet-stream';
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($path);

        return is_string($mimeType) ? strtolower($mimeType) : 'application/octet-stream';
    }

    private function sanitiseOriginalName(string $name): string
    {
        $name = basename(str_replace('\\', '/', str_replace("\0", '', $name)));
        $name = preg_replace('/[^\pL\pN._ -]+/u', '_', $name) ?: 'upload';

        return Str::limit(trim($name), 120, '');
    }
}
