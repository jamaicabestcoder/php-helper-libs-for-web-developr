<?php

declare(strict_types=1);

namespace Modular\Helpers;

class HttpRequest
{
    /**
     * Retrieves all GET parameters.
     *
     * @return array
     */
    public static function getParams(): array
    {
        return $_GET;
    }

    /**
     * Retrieves a specific GET parameter.
     *
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public static function getParam(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    /**
     * Retrieves all POST parameters.
     *
     * @return array
     */
    public static function postParams(): array
    {
        return $_POST;
    }

    /**
     * Retrieves a specific POST parameter.
     *
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public static function postParam(string $key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    /**
     * Retrieves all cookies.
     *
     * @return array
     */
    public static function cookies(): array
    {
        return $_COOKIE;
    }

    /**
     * Retrieves a specific cookie.
     *
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public static function cookie(string $key, $default = null)
    {
        return $_COOKIE[$key] ?? $default;
    }

    /**
     * Retrieves all HTTP headers.
     *
     * @return array
     */
    public static function headers(): array
    {
        return getallheaders();
    }

    /**
     * Retrieves a specific HTTP header.
     *
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public static function header(string $key, $default = null)
    {
        $headers = getallheaders();
        return $headers[$key] ?? $default;
    }

    /**
     * Retrieves the HTTP method of the request.
     *
     * @return string
     */
    public static function method(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

    /**
     * Retrieves the request URI (e.g. "/about", "/api/data").
     *
     * @return string
     */
    public static function getUri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = strtok($uri, '?'); // Remove query string if present
        return rtrim($uri, '/') ?: '/';
    }

    /**
     * Checks if the request method matches a specific method.
     *
     * @param string $method
     * @return bool
     */
    public static function isMethod(string $method): bool
    {
        return strcasecmp(self::method(), $method) === 0;
    }

    /**
     * Checks if the request is secure (HTTPS).
     *
     * @return bool
     */
    public static function isSecure(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443;
    }

    /**
     * Retrieves the raw request body.
     *
     * @return string
     */
    public static function rawBody(): string
    {
        return file_get_contents('php://input');
    }

    /**
     * Parses JSON from the raw request body.
     *
     * @return array|null
     */
    public static function jsonBody(): ?array
    {
        $body = self::rawBody();
        $decoded = json_decode($body, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }

    /**
     * Retrieves all uploaded files.
     *
     * @return array
     */
    public static function files(): array
    {
        return $_FILES;
    }

    /**
     * Retrieves a specific uploaded file.
     *
     * @param string $key
     * @return array|null Returns the file array or null if not found
     */
    public static function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    /**
     * Retrieves a specific uploaded file with error checking.
     *
     * @param string $key
     * @return array|null Returns the file array if valid, null otherwise
     */
    public static function getFile(string $key): ?array
    {
        $file = $_FILES[$key] ?? null;

        if ($file && isset($file['error']) && $file['error'] !== UPLOAD_ERR_OK) {
            return null; // File upload had errors
        }

        return $file && !empty($file['name']) ? $file : null;
    }

    /**
     * Checks if a specific file was uploaded successfully.
     *
     * @param string $key
     * @return bool
     */
    public static function hasFile(string $key): bool
    {
        $file = $_FILES[$key] ?? null;
        return $file && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK && !empty($file['name']);
    }

    /**
     * Gets the upload error message for a specific file.
     *
     * @param string $key
     * @return string|null Returns error message or null if no error/no file
     */
    public static function getFileError(string $key): ?string
    {
        $file = $_FILES[$key] ?? null;

        if (!$file || !isset($file['error'])) {
            return null;
        }

        $errorMessages = [
            UPLOAD_ERR_OK => 'No error',
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive in php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive in HTML form',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension',
        ];

        return $errorMessages[$file['error']] ?? 'Unknown error';
    }
}
