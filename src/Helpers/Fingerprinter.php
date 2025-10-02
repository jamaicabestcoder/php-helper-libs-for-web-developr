<?php

declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class Fingerprinter
 *
 * Generates and validates a device/browser fingerprint based on request-specific information.
 * Can be used to help detect suspicious or repeated automated submissions.
 *
 * @package Modular\Helpers
 */
class Fingerprinter
{
    /**
     * Secret key used as part of the fingerprint hash.
     *
     * @var string
     */
    private string $secretKey;

    /**
     * Fingerprinter constructor.
     *
     * @param string|null $secretKey Optional secret key to make fingerprinting more unique.
     *                               If not provided, a random 64-character string is generated.
     */
    public function __construct(?string $secretKey = null)
    {
        $this->secretKey = $secretKey ?? bin2hex(random_bytes(32));
    }

    /**
     * Generates a unique fingerprint string based on user-agent, IP address, and language.
     * If any value is not provided, it falls back to the corresponding $_SERVER variable.
     *
     * @param string|null $user_agent     Optional user-agent string.
     * @param string|null $user_ip        Optional IP address.
     * @param string|null $user_language  Optional accepted language string.
     *
     * @return string A SHA-256 hash representing the fingerprint.
     */
    public function createFingerprint(
        ?string $user_agent = null,
        ?string $user_ip = null,
        ?string $user_language = null
    ): string {
        if ($user_agent === null && isset($_SERVER['HTTP_USER_AGENT'])) {
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
        }

        if ($user_ip === null && isset($_SERVER['REMOTE_ADDR'])) {
            $user_ip = $_SERVER['REMOTE_ADDR'];
        }

        if ($user_language === null && isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            $user_language = $_SERVER['HTTP_ACCEPT_LANGUAGE'];
        }

        $components = [
            $user_agent ?? '',
            $user_ip ?? '',
            $user_language ?? '',
            $this->secretKey
        ];

        return hash('sha256', implode('|', $components));
    }


    /**
     * Validates a provided fingerprint against the current environment.
     *
     * @param string $fingerprint The fingerprint string to validate.
     *
     * @return bool True if the fingerprint matches the current request, false otherwise.
     */
    public function validateFingerprint(string $fingerprint): bool
    {
        return hash_equals($this->createFingerprint(), $fingerprint);
    }
}
