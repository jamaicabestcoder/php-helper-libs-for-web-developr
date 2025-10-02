<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class Sanitizer
 *
 * Provides methods for sanitizing input data by stripping or escaping harmful characters.
 * It includes methods for specific contexts such as HTML, SQL, or JavaScript to ensure input 
 * safety and prevent security vulnerabilities like XSS and SQL injection.
 */
class Sanitizer
{
    /**
     * Sanitizes input for safe use in HTML contexts.
     *
     * This method escapes characters that could cause cross-site scripting (XSS) attacks 
     * when the input is embedded in HTML. It uses PHP's `htmlspecialchars()` function 
     * to convert special characters to their respective HTML entities.
     *
     * @param string $input The input string to sanitize.
     * @param int $flags Optional flags for `htmlspecialchars()` (default is ENT_QUOTES).
     * @param string $encoding The character encoding to use (default is UTF-8).
     * @return string The sanitized HTML-safe string.
     */
    public function sanitizeHtml(string $input, int $flags = ENT_QUOTES, string $encoding = 'UTF-8'): string
    {
        return htmlspecialchars($input, $flags, $encoding);
    }

    /**
     * Sanitizes input for safe use in SQL queries.
     *
     * This method escapes potentially harmful characters in the input to prevent SQL injection.
     * It uses `mysqli_real_escape_string()` to escape the input for MySQL queries.
     * (Note: This method requires an active database connection to work correctly).
     *
     * @param string $input The input string to sanitize.
     * @param \mysqli $connection The database connection object.
     * @return string The sanitized SQL-safe string.
     */
    public function sanitizeSql(string $input, \mysqli $connection): string
    {
        return mysqli_real_escape_string($connection, $input);
    }

    /**
     * Sanitizes input for safe use in JavaScript contexts.
     *
     * This method escapes characters that could cause JavaScript injection attacks when 
     * the input is embedded in a JavaScript string. It ensures that potentially dangerous 
     * characters are safely escaped to prevent malicious code execution.
     *
     * @param string $input The input string to sanitize.
     * @return string The sanitized JavaScript-safe string.
     */
    public function sanitizeJavaScript(string $input): string
    {
        // Escape characters for JavaScript context
        return addslashes($input);
    }

    /**
     * Strips any harmful HTML tags from the input.
     *
     * This method removes all HTML and PHP tags from the input string. 
     * It can optionally allow specific tags.
     *
     * @param string $input The input string to sanitize.
     * @param string|null $allowedTags A string of allowed tags (default is null, which allows no tags).
     * @return string The sanitized string with harmful tags removed.
     */
    public function stripHtmlTags(string $input, ?string $allowedTags = null): string
    {
        return strip_tags($input, $allowedTags);
    }

    /**
     * Sanitizes input for use in URLs.
     *
     * This method ensures that the input is URL-safe by encoding special characters 
     * and converting spaces into %20 (or the appropriate URL encoding).
     *
     * @param string $input The input string to sanitize.
     * @return string The sanitized URL-safe string.
     */
    public function sanitizeUrl(string $input): string
    {
        return urlencode($input);
    }

    /**
     * Sanitizes an array of data by applying the relevant sanitization method.
     *
     * This method will iterate through the provided array and sanitize each element
     * according to the selected context (e.g., HTML, SQL, JavaScript).
     *
     * @param array $data The input array to sanitize.
     * @param string $context The sanitization context: 'html', 'sql', 'js', etc.
     * @param \mysqli|null $connection The database connection object (required for SQL sanitization).
     * @return array The sanitized array.
     */
    public function sanitizeArray(array $data, string $context = 'strip_tags'): array
    {
        foreach ($data as $key => $value) {
            switch ($context) {
                case 'html':
                    $data[$key] = $this->sanitizeHtml($value);
                    break;
                // case 'sql':
                //     if ($connection) {
                //         $data[$key] = $this->sanitizeSql($value, $connection);
                //     }
                //     break;
                case 'js':
                    $data[$key] = $this->sanitizeJavaScript($value);
                    break;
                case 'url':
                    $data[$key] = $this->sanitizeUrl($value);
                    break;
                case 'strip_tags':
                    $data[$key] = $this->stripHtmlTags($value);
                    break;
                default:
                    // Default is HTML sanitization
                    $data[$key] = $this->sanitizeHtml($value);
                    break;
            }
        }

        return $data;
    }
}
