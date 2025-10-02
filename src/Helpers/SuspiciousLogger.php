<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class SuspiciousLogger
 *
 * Logs suspicious activity such as spam attempts, rate-limit violations,
 * bot-like requests, etc. Logs are stored as JSON entries and rotated when a max size is reached.
 *
 * @package Core\Helpers
 */
class SuspiciousLogger
{
    /**
     * The path to the log file.
     *
     * @var string
     */
    private string $logPath;

    /**
     * Maximum size of the log file before rotation (in bytes).
     *
     * @var int
     */
    private int $maxFileSize;

    /**
     * SuspiciousLogger constructor.
     *
     * @param string|null $logPath      Optional path to the log file.
     * @param int         $maxFileSize  Maximum file size in bytes (default: 10 MB).
     */
    public function __construct(?string $logPath = null, int $maxFileSize = 10485760)
    {
        $this->logPath = $logPath ?? _dirRoot . '/storage/logs/security.log';
        $this->maxFileSize = $maxFileSize;
        $this->ensureLogFileExists();
    }

    /**
     * Logs a suspicious event with optional context data.
     *
     * @param string $eventType A short label for the event (e.g., 'honeypot_triggered').
     * @param array  $context   Additional data related to the event.
     *
     * @return void
     */
    public function log(string $eventType, array $context = []): void
    {
        $entry = json_encode([
            'timestamp' => date('c'),
            'event' => $eventType,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'context' => $context
        ]);

        $this->rotateLogIfNeeded();
        file_put_contents($this->logPath, $entry . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    /**
     * Rotates the log file if it exceeds the configured max size.
     *
     * Renames the current log file by appending the current timestamp.
     *
     * @return void
     */
    private function rotateLogIfNeeded(): void
    {
        if (file_exists($this->logPath) &&
            filesize($this->logPath) >= $this->maxFileSize) {
            rename($this->logPath, $this->logPath . '.' . time());
        }
    }

    /**
     * Ensures the log file and its directory exist.
     *
     * @return void
     */
    private function ensureLogFileExists(): void
    {
        if (!file_exists($this->logPath)) {
            @mkdir(dirname($this->logPath), 0755, true);
            @touch($this->logPath);
        }
    }
}
