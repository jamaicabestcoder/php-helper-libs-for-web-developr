<?php

declare(strict_types=1);

namespace Modular\Helpers;



/**
 * Class HashingHelper
 *
 * Provides utilities for hashing and verifying passwords using algorithms like bcrypt and Argon2,
 * and for generating and validating cryptographic tokens.
 */
class HashingHelper
{
    /**
     * Hashes a password using bcrypt or Argon2 (depending on the PHP version).
     *
     * @param string $password The password to hash.
     * @return string The hashed password.
     * @throws \Exception If the password cannot be hashed.
     */
    public static function hashPassword(string $password, string $alg): string
    {
        return password_hash($password, $alg); // Using Argon2i
        
    }

    /**
     * Verifies if a password matches a hashed password.
     *
     * @param string $password The plain password to verify.
     * @param string $hashedPassword The hashed password to check against.
     * @return bool True if the password matches, false otherwise.
     */
    public static function verifyPassword(string $password, string $hashedPassword): bool
    {
        return password_verify($password, $hashedPassword);
    }

    /**
     * Generates a secure cryptographic token (e.g., for email verification).
     *
     * @param int $length The length of the token.
     * @return string The generated token.
     */
    public static function generateToken(int $length = 64): string
    {
        // Generate a random token using a cryptographically secure method.
        return bin2hex(random_bytes($length));
    }

    /**
     * Validates a given cryptographic token.
     *
     * @param string $token The token to validate.
     * @param string $expectedToken The expected valid token.
     * @return bool True if the token matches, false otherwise.
     */
    public static function validateToken(string $token, string $expectedToken): bool
    {
        return hash_equals($expectedToken, $token); // Secure token comparison
    }
}
