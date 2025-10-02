<?php
declare(strict_types=1);

namespace Modular\Helpers;


/**
 * Class InputValidator
 *
 * A helper class for validating different types of user input, including emails, passwords,
 * text, URLs, integers, floats, and custom regex patterns. It also integrates input sanitization.
 */
class InputValidator
{
    private Sanitizer $sanitizer;

    public function __construct()
    {
        $this->sanitizer = new Sanitizer();
    }

    /**
     * Validates an email address.
     *
     * @param string $email The email address to validate.
     * @return bool Returns true if the email is valid, false otherwise.
     */
    public function validateEmail(string $email): string|false
    {
        $email = $this->sanitizer->sanitizeHtml($email);
        return filter_var($email, FILTER_VALIDATE_EMAIL) ?: false;
    }

    /**
     * Validates a password based on security criteria.
     *
     * @param string $password The password to validate.
     * @param int $minLength Minimum password length (default is 8 characters).
     * @param bool $requireNumbers Require at least one number.
     * @param bool $requireSpecial Require at least one special character.
     * @return bool Returns true if the password meets the security requirements.
     */
    public function validatePassword(string $password, int $minLength = 8, bool $requireNumbers = true, bool $requireSpecial = true): bool
    {
        $password = $this->sanitizer->sanitizeHtml($password);
        if (strlen($password) < $minLength) {
            return false;
        }
        if ($requireNumbers && !preg_match('/\d/', $password)) {
            return false;
        }
        if ($requireSpecial && !preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            return false;
        }
        return true;
    }

    /**
     * Validates a URL.
     *
     * @param string $url The URL to validate.
     * @return bool Returns true if the URL is valid, false otherwise.
     */
    public function validateUrl(string $url): bool
    {
        $url = $this->sanitizer->sanitizeUrl($url);
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validates if a string is an integer.
     *
     * @param string $input The input string to validate.
     * @return bool Returns true if the input is a valid integer, false otherwise.
     */
    public function validateInteger(string $input): bool
    {
        $input = $this->sanitizer->sanitizeHtml($input);
        return filter_var($input, FILTER_VALIDATE_INT) !== false;
    }

    /**
     * Validates if a string is a valid float.
     *
     * @param string $input The input string to validate.
     * @return bool Returns true if the input is a valid float, false otherwise.
     */
    public function validateFloat(string $input): bool
    {
        $input = $this->sanitizer->sanitizeHtml($input);
        return filter_var($input, FILTER_VALIDATE_FLOAT) !== false;
    }

    /**
     * Validates if a string contains only alphabetic characters.
     *
     * @param string $input The input string to validate.
     * @return bool Returns true if the input contains only alphabetic characters, false otherwise.
     */
    public function validateAlpha(string $input): bool
    {
        $input = $this->sanitizer->sanitizeHtml($input);
        return ctype_alpha($input);
    }

    /**
     * Validates if a string contains only alphanumeric characters.
     *
     * @param string $input The input string to validate.
     * @return bool Returns true if the input contains only letters and numbers, false otherwise.
     */
    public function validateAlphanumeric(string $input): bool
    {
        $input = $this->sanitizer->sanitizeHtml($input);
        return ctype_alnum($input);
    }

    /**
     * Validates a string against a custom regular expression pattern.
     *
     * @param string $input The input string to validate.
     * @param string $pattern The regex pattern to validate the input against.
     * @return bool Returns true if the input matches the regex pattern, false otherwise.
     */
    public function validateRegex(string $input, string $pattern): bool
    {
        $input = $this->sanitizer->sanitizeHtml($input);
        return preg_match($pattern, $input) === 1;
    }

    /**
     * Validates a general form input.
     *
     * @param string $input The input string to validate.
     * @return string The sanitized input with special HTML characters converted.
     */
    public function validateFormInput(string $input): string
    {
        return $this->sanitizer->sanitizeHtml($input);
    }
}
