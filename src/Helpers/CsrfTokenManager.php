<?php
declare(strict_types=1);

namespace Modular\Helpers;

class CsrfTokenManager
{
    /**
     * The key used to store the CSRF token in the session.
     */
    const TOKEN_SESSION_KEY = 'csrf_token';

    /**
     * Generates and returns a CSRF token.
     *
     * @return string The generated CSRF token.
     */
    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    /**
     * Stores a CSRF token in the session.
     *
     * @param string $token
     * @param Session|null $session
     */
    public static function setCsrfTokenSession(string $token, $session = null): void
    {
        if ($session) {
            $session->set(self::TOKEN_SESSION_KEY, $token);
        } else {
            $_SESSION[self::TOKEN_SESSION_KEY] = $token;
        }
    }

    /**
     * Retrieves the CSRF token from the session.
     *
     * @param Session|null $session
     * @return string|null
     */
    public static function getStoredToken($session = null): ?string
    {
        if ($session) {
            return $session->get(self::TOKEN_SESSION_KEY);
        }
        return $_SESSION[self::TOKEN_SESSION_KEY] ?? null;
    }

    /**
     * Validates the CSRF token provided by the user.
     *
     * @param string $token
     * @param Session|null $session
     * @return bool
     */
    public static function validateToken(string $token, $session = null): bool
    {
        $stored = self::getStoredToken($session);

        if (!$stored) {
            return false;
        }

        return hash_equals($stored, $token);
    }

    /**
     * Clears the CSRF token from the session.
     *
     * @param Session|null $session
     */
    public static function clearToken($session = null): void
    {
        if ($session) {
            $session->unset(self::TOKEN_SESSION_KEY);
        } else {
            unset($_SESSION[self::TOKEN_SESSION_KEY]);
        }
    }

    /**
     * Ensures a CSRF token exists in the session.
     *
     * @param Session|null $session
     */
    public static function ensureToken($session = null): void
    {
        self::startSession($session);

        if (self::getStoredToken($session) === null) {
            self::setCsrfTokenSession(self::generateToken(), $session);
        }
    }

    /**
     * Generates a hidden HTML input field with the CSRF token.
     *
     * @return string
     */
    public static function generateHtmlInput(): string
    {
        $token = self::getStoredToken();

        if (!$token) {
            throw new \RuntimeException('CSRF token not found in session.');
        }

        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Starts a session if not already started.
     * @param Session|null $session
     */
    public static function startSession($session): void
    {
        if (!$session->isActive()) {
            $session->startSession();
        }
    }
}
