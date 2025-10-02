<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class RateLimiter
 *
 * Simple file-based rate limiter to limit the number of allowed actions per identifier (e.g., IP address)
 * within a given time window.
 *
 * Logs request timestamps in individual files per identifier using SHA-256 filename hashing.
 *
 * @package Core\Helpers
 */
class RateLimiter
{
    /**
     * Maximum number of requests allowed within the period.
     *
     * @var int
     */
    private int $maxRequests;

    /**
     * Time window for rate limiting in seconds.
     *
     * @var int
     */
    private int $period;

    /**
     * Directory path where rate limiting logs are stored.
     *
     * @var string
     */
    private string $storagePath;

    /**
     * Time-to-live for a rate limit file before it's deleted during cleanup (in seconds).
     *
     * @var int
     */
    private int $fileTtl;

    /**
     * RateLimiter constructor.
     *
     * @param int         $maxRequests   Maximum number of allowed requests in the time window.
     * @param int         $period        Time window in seconds.
     * @param string|null $storagePath   Custom log directory path. Defaults to /storage/rate_limiting/.
     * @param int         $fileTtl       Max lifetime for each log file before it gets cleaned up.
     */
    public function __construct(
        int $maxRequests = 100,
        int $period = 60,
        ?string $storagePath = null,
        int $fileTtl = 86400
    ) {
        $this->maxRequests = $maxRequests;
        $this->period = $period;
        $this->fileTtl = $fileTtl;
        $this->storagePath = $storagePath ?? _dirRoot . '/storage/rate_limiting/';
        $this->ensureStorageExists();
    }

    /**
     * Checks whether the given identifier has exceeded the allowed request rate.
     *
     * @param string $identifier A unique identifier, typically an IP address.
     *
     * @return bool True if the rate limit has been exceeded; false otherwise.
     */
    public function isRateLimited(string $identifier): bool
    {
        $filename = $this->getFilename($identifier);
        $now = time();

        try {
            $data = $this->readLogFile($filename);
            $windowStart = $now - $this->period;

            $data = array_filter($data, fn($time) => $time > $windowStart);

            if (count($data) >= $this->maxRequests) {
                return true;
            }

            $data[] = $now;
            $this->writeLogFile($filename, $data);
            return false;

        } catch (\RuntimeException $e) {
            error_log("RateLimiter error: " . $e->getMessage());
            return false; // Fail open on error
        }
    }

    /**
     * Alias for `!isRateLimited()`.
     *
     * @param string $identifier
     * @return bool True if the request is allowed; false if rate-limited.
     */
    public function allow(string $identifier): bool
    {
        $filename = $this->getFilename($identifier);
        $now = time();

        try {
            $data = $this->readLogFile($filename);
            $windowStart = $now - $this->period;

            $data = array_filter($data, fn($time) => $time > $windowStart);

            if (count($data) >= $this->maxRequests) {
                return false;
            }

            $data[] = $now;
            $this->writeLogFile($filename, $data);
            return true;

        } catch (\RuntimeException $e) {
            error_log("RateLimiter error: " . $e->getMessage());
            return true; // Fail open for production safety
        }
    }

    /**
     * Deletes expired rate limit log files from the storage directory.
     *
     * @return void
     */
    public function cleanupExpired(): void
    {
        $files = glob($this->storagePath . '*.log');
        $now = time();

        foreach ($files as $file) {
            if ($now - filemtime($file) > $this->fileTtl) {
                @unlink($file);
            }
        }
    }

    /**
     * Gets the full path to the log file for a given identifier.
     *
     * @param string $identifier
     * @return string The full path to the hashed log file.
     */
    private function getFilename(string $identifier): string
    {
        return $this->storagePath . hash('sha256', $identifier) . '.log';
    }

    /**
     * Reads the request timestamps from the log file.
     *
     * @param string $filename
     * @return array Array of timestamps (ints).
     *
     * @throws \RuntimeException if file read fails.
     */
    private function readLogFile(string $filename): array
    {
        if (!file_exists($filename)) {
            return [];
        }

        $content = file_get_contents($filename);
        if ($content === false) {
            throw new \RuntimeException("Failed to read rate limit file");
        }

        return json_decode($content, true) ?? [];
    }

    /**
     * Writes the updated request timestamps to the log file.
     *
     * @param string $filename
     * @param array $data
     *
     * @return void
     *
     * @throws \RuntimeException if file write fails.
     */
    private function writeLogFile(string $filename, array $data): void
    {
        $result = file_put_contents(
            $filename,
            json_encode($data),
            LOCK_EX
        );

        if ($result === false) {
            throw new \RuntimeException("Failed to write rate limit file");
        }
    }

    /**
     * Ensures that the log storage directory exists.
     *
     * @return void
     *
     * @throws \RuntimeException if the directory cannot be created.
     */
    private function ensureStorageExists(): void
    {
        if (!file_exists($this->storagePath)) {
            if (!mkdir($this->storagePath, 0755, true) && !is_dir($this->storagePath)) {
                throw new \RuntimeException("Failed to create rate limit directory");
            }
        }
    }
}