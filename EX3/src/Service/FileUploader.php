<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileUploader
{
    private string $uploadDir;

    public function __construct(string $uploadDir)
    {
        $this->uploadDir = rtrim($uploadDir, '/');
    }

    public function upload(UploadedFile $file, array $allowedMimeTypes = [], int $maxSize = 5 * 1024 * 1024): ?string
    {
        if ($file->getError() !== UPLOAD_ERR_OK) {
            return null;
        }

        if ($maxSize > 0 && $file->getSize() > $maxSize) {
            return null;
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $hash = md5(uniqid() . '_' . $originalName);
        $subDir = substr($hash, 0, 2) . '/' . substr($hash, 2, 2);
        $uniqueName = $hash . '.' . $extension;
        $relativePath = $subDir . '/' . $uniqueName;
        $fullPath = $this->uploadDir . '/' . $relativePath;

        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0777, true)) {
                return null;
            }
        }

        if ($file->move($dir, $uniqueName)) {
            return $relativePath;
        }

        return null;
    }

    public function delete(string $relativePath): bool
    {
        $fullPath = $this->uploadDir . '/' . $relativePath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }
}