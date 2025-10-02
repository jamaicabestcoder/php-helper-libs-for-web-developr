<?php
declare(strict_types=1);

namespace Modular\Helpers;

use InvalidArgumentException;
use RuntimeException;

class PictureHelper
{
    private const DEFAULT_MAX_SIZE = 5 * 1024 * 1024; // 5MB
    private const DEFAULT_ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    private const DEFAULT_QUALITY = 85;
    private const THUMBNAIL_WIDTH = 300;
    

    /**
     * Upload and process an image file
     *
     * @param array $file The $_FILES array element
     * @param string $uploadDir Destination directory
     * @param array $options Configuration options
     * @return array [
     *     'path' => string,
     *     'filename' => string,
     *     'thumbnail' => string|null,
     *     'width' => int,
     *     'height' => int
     * ]
     * @throws InvalidArgumentException|RuntimeException
     */
    public static function uploadImage(array $file, string $uploadDir, array $options = []): array
    {
        $options = array_merge([
            'max_size' => self::DEFAULT_MAX_SIZE,
            'allowed_types' => self::DEFAULT_ALLOWED_TYPES,
            'create_thumbnail' => true,
            'quality' => self::DEFAULT_QUALITY,
            'resize' => null, // ['width' => x, 'height' => y]
            'prefix' => '',
            'overwrite' => false
        ], $options);

        // Validate upload directory
        self::validateUploadDir($uploadDir);

        // Validate file
        self::validateImageFile($file, $options['max_size'], $options['allowed_types']);

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $options['prefix'] . uniqid() . '.' . strtolower($extension);
        $destination = rtrim($uploadDir, '/') . '/' . $filename;

        // Check if file exists (if overwrite is false)
        if (!$options['overwrite'] && file_exists($destination)) {
            throw new RuntimeException('File already exists');
        }

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Failed to move uploaded file');
        }

        // Process image
        $result = [
            'path' => $destination,
            'filename' => $filename,
            'thumbnail' => null,
            'width' => 0,
            'height' => 0
        ];

        try {
            $imageInfo = getimagesize($destination);
            $result['width'] = $imageInfo[0];
            $result['height'] = $imageInfo[1];

            // Resize if needed
            if ($options['resize']) {
                self::resizeImage(
                    $destination,
                    $destination,
                    $options['resize']['width'],
                    $options['resize']['height'],
                    $options['quality']
                );
                $imageInfo = getimagesize($destination);
                $result['width'] = $imageInfo[0];
                $result['height'] = $imageInfo[1];
            }

            // Create thumbnail
            if ($options['create_thumbnail']) {
                $thumbnailPath = self::createThumbnail(
                    $destination,
                    $uploadDir,
                    $options['quality']
                );
                $result['thumbnail'] = $thumbnailPath;
            }
        } catch (\Exception $e) {
            // Clean up if processing fails
            unlink($destination);
            throw new RuntimeException('Image processing failed: ' . $e->getMessage());
        }

        return $result;
    }

    /**
     * Create a thumbnail from an image
     */
    public static function createThumbnail(
        string $sourcePath,
        string $destinationDir,
        int $quality = self::DEFAULT_QUALITY
    ): string {
        $filename = 'thumb_' . basename($sourcePath);
        $destination = rtrim($destinationDir, '/') . '/' . $filename;

        self::resizeImage(
            $sourcePath,
            $destination,
            self::THUMBNAIL_WIDTH,
            null,
            $quality
        );

        return $destination;
    }

    /**
     * Resize an image
     */
    public static function resizeImage(
        string $sourcePath,
        string $destinationPath,
        ?int $targetWidth,
        ?int $targetHeight = null,
        int $quality = self::DEFAULT_QUALITY
    ): void {
        list($originalWidth, $originalHeight, $type) = getimagesize($sourcePath);

        // Calculate new dimensions while maintaining aspect ratio
        if ($targetWidth && !$targetHeight) {
            $ratio = $originalHeight / $originalWidth;
            $targetHeight = (int)round($targetWidth * $ratio);
        } elseif ($targetHeight && !$targetWidth) {
            $ratio = $originalWidth / $originalHeight;
            $targetWidth = (int)round($targetHeight * $ratio);
        }

        // Create image resource
        switch ($type) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($sourcePath);
                break;
            case IMAGETYPE_WEBP:
                $image = imagecreatefromwebp($sourcePath);
                break;
            default:
                throw new InvalidArgumentException('Unsupported image type');
        }

        // Create new image
        $thumbnail = imagescale($image, $targetWidth, $targetHeight);

        // Save image
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($thumbnail, $destinationPath, $quality);
                break;
            case IMAGETYPE_PNG:
                imagepng($thumbnail, $destinationPath, (int)round(9 * $quality / 100));
                break;
            case IMAGETYPE_WEBP:
                imagewebp($thumbnail, $destinationPath, $quality);
                break;
        }

        // Free memory
        imagedestroy($image);
        imagedestroy($thumbnail);
    }

    /**
     * Validate upload directory
     */
    private static function validateUploadDir(string $uploadDir): void
    {
        if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
            throw new InvalidArgumentException(
                'Upload directory does not exist or is not writable'
            );
        }
    }

    /**
     * Validate image file
     */
    private static function validateImageFile(
        array $file,
        int $maxSize,
        array $allowedTypes
    ): void {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::getUploadError($file['error']));
        }

        // Check file size
        if ($file['size'] > $maxSize) {
            throw new InvalidArgumentException(
                sprintf('File too large. Maximum size is %dMB', $maxSize / 1024 / 1024)
            );
        }

        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedTypes, true)) {
            throw new InvalidArgumentException(
                sprintf('Invalid file type. Allowed types: %s', implode(', ', $allowedTypes))
            );
        }

        // Verify image
        if (!getimagesize($file['tmp_name'])) {
            throw new InvalidArgumentException('File is not a valid image');
        }
    }

    /**
     * Get upload error message
     */
    private static function getUploadError(int $errorCode): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension',
            default => 'Unknown upload error',
        };
    }
}
