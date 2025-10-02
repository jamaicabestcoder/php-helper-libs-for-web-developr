<?php
declare(strict_types=1);

namespace Modular\Helpers;

class Csrfprotection
{
    private string $tokenSessionKey = 'csrf_tokens';
    private int $tokenLength = 32;
    private int $maxTokens = 5;
    private int $tokenLifetime = 3600;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->initializeTokensArray();
        $this->cleanExpiredTokens();
    }

    /**
     * Initialize tokens array if not exists
     */
    private function initializeTokensArray(): void
    {
        if (!isset($_SESSION[$this->tokenSessionKey]) || !is_array($_SESSION[$this->tokenSessionKey])) {
            $_SESSION[$this->tokenSessionKey] = [];
        }
    }

    /**
     * Generate a new token with timestamp
     */
    public function generateToken(string $identifier = 'default'): string
    {
        $token = CsrfTokenManager::generateToken($this->tokenLength);

        $tokenData = [
            'token' => $token,
            'created_at' => time(),
            'identifier' => $identifier
        ];

        // Add to session
        $_SESSION[$this->tokenSessionKey][] = $tokenData;

        // Limit the number of stored tokens
        $this->limitTokens();

        return $token;
    }

    /**
     * Validate token
     */
    public function validateToken(string $token, string $identifier = 'default'): bool
    {
        $this->cleanExpiredTokens();

        foreach ($_SESSION[$this->tokenSessionKey] as $key => $tokenData) {
            if (
                hash_equals($tokenData['token'], $token) &&
                $tokenData['identifier'] === $identifier
            ) {

                // Remove used token (one-time use)
                unset($_SESSION[$this->tokenSessionKey][$key]);
                // Reindex array
                $_SESSION[$this->tokenSessionKey] = array_values($_SESSION[$this->tokenSessionKey]);
                return true;
            }
        }

        return false;
    }

    /**
     * Clean expired tokens
     */
    private function cleanExpiredTokens(): void
    {
        $currentTime = time();

        $_SESSION[$this->tokenSessionKey] = array_filter(
            $_SESSION[$this->tokenSessionKey],
            function ($tokenData) use ($currentTime) {
                return ($currentTime - $tokenData['created_at']) < $this->tokenLifetime;
            }
        );

        // Reindex array after filtering
        $_SESSION[$this->tokenSessionKey] = array_values($_SESSION[$this->tokenSessionKey]);
    }

    /**
     * Limit number of stored tokens
     */
    private function limitTokens(): void
    {
        if (count($_SESSION[$this->tokenSessionKey]) > $this->maxTokens) {
            // Remove oldest tokens
            usort($_SESSION[$this->tokenSessionKey], function ($a, $b) {
                return $a['created_at'] - $b['created_at'];
            });

            $_SESSION[$this->tokenSessionKey] = array_slice(
                $_SESSION[$this->tokenSessionKey],
                -$this->maxTokens
            );
        }
    }

    /**
     * Get token field for forms
     */
    public function getTokenField(string $identifier = 'default'): string
    {
        $token = $this->generateToken($identifier);
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Generate meta tag for AJAX requests
     */
    public function getMetaTag(string $identifier = 'default'): string
    {
        // For meta tags, we want a persistent token, so we'll use a different approach
        $token = $this->getPersistentToken($identifier);
        return '<meta name="csrf-token" content="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Get a persistent token (not one-time use) for meta tags
     */
    private function getPersistentToken(string $identifier = 'default'): string
    {
        $this->cleanExpiredTokens();

        // Look for existing valid token
        foreach ($_SESSION[$this->tokenSessionKey] as $tokenData) {
            if ($tokenData['identifier'] === $identifier) {
                return $tokenData['token'];
            }
        }

        // Generate new one if none exists
        return $this->generateToken($identifier);
    }

    /**
     * Get all tokens (for debugging)
     */
    public function getTokens(): array
    {
        return $_SESSION[$this->tokenSessionKey] ?? [];
    }

    /**
     * Clear all tokens
     */
    public function clearAll(): void
    {
        $_SESSION[$this->tokenSessionKey] = [];
    }

    /**
     * Set token lifetime
     */
    public function setTokenLifetime(int $lifetime): void
    {
        $this->tokenLifetime = $lifetime;
    }

    /**
     * Set maximum tokens
     */
    public function setMaxTokens(int $maxTokens): void
    {
        $this->maxTokens = $maxTokens;
    }

    /**
     * Simple token validation (compatible with CsrfTokenManager interface)
     */
    public function validateSimpleToken(string $token): bool
    {
        return $this->validateToken($token, 'default');
    }

    /**
     * Generate simple token (compatible with CsrfTokenManager interface)
     */
    public function generateSimpleToken(): string
    {
        return $this->generateToken('default');
    }

    /**
     * Get simple token field (compatible with CsrfTokenManager interface)
     */
    public function getSimpleTokenField(): string
    {
        return $this->getTokenField('default');
    }
}
