<?php
declare(strict_types=1);

namespace Modular\Helpers;

class Session
{
    /**
     * Starts the session with security settings
     *
     * @param array $options Session configuration options
     */
    public function startSession(array $options = []): void
    {
        if ($this->isActive()) {
            return;
        }

        $defaultOptions = [
            'cookie_httponly' => true,
            'cookie_secure' => $_SERVER['HTTPS'] ?? false,
            'cookie_samesite' => 'Strict',
            'use_strict_mode' => true
        ];

        session_start(array_merge($defaultOptions, $options));
    }

    /**
     * Set a session variable.
     *
     * @param string $key The name of the session variable.
     * @param mixed $value The value to store in the session.
     */
    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get a session variable.
     *
     * @param string $key The name of the session variable.
     * @return mixed The value of the session variable, or null if not set.
     */
    public function get(string $key): mixed
    {
        return $_SESSION[$key] ?? null;
    }

    /**
     * Check if a session variable is set.
     *
     * @param string $key The name of the session variable.
     * @return bool True if the session variable is set, false otherwise.
     */
    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Unset a session variable.
     *
     * @param string $key The name of the session variable.
     */
    public function unset(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Clear all session data.
     */
    public function clear(): void
    {
        session_unset();
        session_destroy();
    }

    /**
     * Regenerate session ID to prevent session fixation attacks.
     *
     * @param bool $deleteOldSession Whether to delete the old session data.
     */
    public function regenerateSession(bool $deleteOldSession = true): void
    {
        session_regenerate_id($deleteOldSession);
    }

    public function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

     /**
     * Check if session is active
     */
    public function isActive(): bool
    {
        return session_status() === PHP_SESSION_ACTIVE;
    }

    /**
     * Get all session data
     */
    public function getAll(): array
    {
        return $_SESSION ?? [];
    }

    /**
     * Get and clear flash message
     */
    public function getFlash(): ?array
    {
        $flash = $this->get('flash');
        $this->unset('flash');
        return $flash;
    }
}
