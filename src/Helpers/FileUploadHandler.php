<?php

declare(strict_types=1);

namespace Modular\Helpers;

class FileUploadHandler
    // SECURITY: For best security, store uploads outside the web root and rename files to avoid collisions and path traversal.
{
    /**
     * Uploads a single file.
     *
     * @param string $inputName The name of the file input field.
     * @param string $destinationDir The directory where the file should be uploaded.
     * @param array $allowedTypes Array of allowed MIME types (e.g., ['image/jpeg', 'image/png']).
     * @param int $maxSize Maximum allowed file size in bytes.
     * @return array An array with `success` and `message` or `filePath` keys.
     */
    public static function uploadFile(
        string $inputName,
        string $destinationDir,
        array $allowedTypes = [],
        int $maxSize = 2 * 1024 * 1024 // Default: 2MB
    ): array {
        if (!isset($_FILES[$inputName])) {
            return ['success' => false, 'message' => 'No file uploaded.'];
        }

        $file = $_FILES[$inputName];
        $fileError = self::handleFileError($file);

        if ($fileError) {
            return $fileError;
        }

        if (!empty($allowedTypes) && !in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'File type not allowed.'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size exceeds the maximum limit.'];
        }

        if (!is_dir($destinationDir) && !mkdir($destinationDir, 0755, true)) {
            return ['success' => false, 'message' => 'Failed to create destination directory.'];
        }

        $safeName = self::sanitizeFileName($file['name']);
        $filePath = rtrim($destinationDir, '/') . '/' . $safeName;

        if (file_exists($filePath)) {
            return ['success' => false, 'message' => 'File already exists.'];
        }

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            return ['success' => false, 'message' => 'Failed to move uploaded file.'];
        }

        return ['success' => true, 'filePath' => $filePath];
    }

    /**
     * Handles errors during file upload.
     *
     * @param array $file The file array.
     * @return array|null An array with `success` and `message` or null if no error.
     */
    private static function handleFileError(array $file): ?array
    {
        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                return null;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['success' => false, 'message' => 'File is too large.'];
            case UPLOAD_ERR_PARTIAL:
                return ['success' => false, 'message' => 'File was only partially uploaded.'];
            case UPLOAD_ERR_NO_FILE:
                return ['success' => false, 'message' => 'No file was uploaded.'];
            case UPLOAD_ERR_NO_TMP_DIR:
                return ['success' => false, 'message' => 'Missing temporary folder.'];
            case UPLOAD_ERR_CANT_WRITE:
                return ['success' => false, 'message' => 'Failed to write file to disk.'];
            case UPLOAD_ERR_EXTENSION:
                return ['success' => false, 'message' => 'A PHP extension stopped the file upload.'];
            default:
                return ['success' => false, 'message' => 'Unknown file upload error.'];
        }
    }

    /**
     * Sanitizes a file name to prevent directory traversal and other issues.
     *
     * @param string $fileName The original file name.
     * @return string The sanitized file name.
     */
    private static function sanitizeFileName(string $fileName): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_\.]/', '_', basename($fileName));
    }

    /**
     * Handles multiple file uploads.
     *
     * @param string $inputName The name of the file input field.
     * @param string $destinationDir The directory where the files should be uploaded.
     * @param array $allowedTypes Array of allowed MIME types (e.g., ['image/jpeg', 'image/png']).
     * @param int $maxSize Maximum allowed file size in bytes.
     * @return array An array containing results for each file.
     */
    public static function uploadMultipleFiles(
        string $inputName,
        string $destinationDir,
        array $allowedTypes = [],
        int $maxSize = 2 * 1024 * 1024
    ): array {
        if (!isset($_FILES[$inputName])) {
            return ['success' => false, 'message' => 'No files uploaded.'];
        }

        $results = [];
        $files = $_FILES[$inputName];

        foreach ($files['name'] as $index => $name) {
            $file = [
                'name' => $name,
                'type' => $files['type'][$index],
                'tmp_name' => $files['tmp_name'][$index],
                'error' => $files['error'][$index],
                'size' => $files['size'][$index]
            ];

            $results[] = self::uploadFileFromArray($file, $destinationDir, $allowedTypes, $maxSize);
        }

        return $results;
    }

    /**
     * Uploads a file from a file array (used for handling multiple files).
     *
     * @param array $file The file array (single file data).
     * @param string $destinationDir The directory where the file should be uploaded.
     * @param array $allowedTypes Array of allowed MIME types.
     * @param int $maxSize Maximum allowed file size in bytes.
     * @return array An array with `success` and `message` or `filePath` keys.
     */
    private static function uploadFileFromArray(
        array $file,
        string $destinationDir,
        array $allowedTypes,
        int $maxSize
    ): array {
        $fileError = self::handleFileError($file);
        if ($fileError) {
            return $fileError;
        }

        if (!empty($allowedTypes) && !in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'File type not allowed.'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size exceeds the maximum limit.'];
        }

        if (!is_dir($destinationDir) && !mkdir($destinationDir, 0755, true)) {
            return ['success' => false, 'message' => 'Failed to create destination directory.'];
        }

        $safeName = self::sanitizeFileName($file['name']);
        $filePath = rtrim($destinationDir, '/') . '/' . $safeName;

        if (file_exists($filePath)) {
            return ['success' => false, 'message' => 'File already exists.'];
        }

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            return ['success' => false, 'message' => 'Failed to move uploaded file.'];
        }

        return ['success' => true, 'filePath' => $filePath];
    }
}
