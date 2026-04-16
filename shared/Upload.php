<?php
declare(strict_types=1);

class Upload
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
    ];

    public static function handleImage(array $file, string $uploadDir, int $maxSize = 5242880): string
    {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('No valid file uploaded.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload error code: ' . $file['error']);
        }

        if ($file['size'] > $maxSize) {
            throw new RuntimeException('File exceeds maximum allowed size of ' . round($maxSize / 1048576, 1) . 'MB.');
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new RuntimeException('File type not allowed. Allowed types: ' . implode(', ', self::ALLOWED_EXTENSIONS));
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, self::ALLOWED_MIMES, true)) {
            throw new RuntimeException('Invalid file MIME type: ' . $mimeType);
        }

        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                throw new RuntimeException('Failed to create upload directory.');
            }
        }

        $randomString = bin2hex(random_bytes(8));
        $filename = time() . '_' . $randomString . '.' . $extension;
        $destination = rtrim($uploadDir, '/') . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Failed to move uploaded file.');
        }

        return $filename;
    }

    public static function deleteImage(string $filepath): bool
    {
        if (file_exists($filepath) && is_file($filepath)) {
            return unlink($filepath);
        }

        return false;
    }

    public static function getUploadPath(string $filename, string $type = 'blog'): string
    {
        $basePaths = [
            'blog'       => dirname(__DIR__) . '/uploads/blog/',
            'properties' => dirname(__DIR__) . '/uploads/properties/',
        ];

        $base = $basePaths[$type] ?? $basePaths['blog'];

        return $base . $filename;
    }
}
