<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class StringHelper 
 *
 * Provides various helper methods for manipulating strings, such as generating slugs,
 * converting strings between CamelCase, snake_case, and kebab-case, and truncating or padding strings.
 */
class StringHelper
{
    /**
     * Generates a slug from a given string.
     *
     * A slug is a URL-friendly version of a string. This method converts the input string
     * to lowercase, replaces spaces and non-alphanumeric characters with hyphens, and removes
     * extra hyphens.
     *
     * @param string $string The string to convert into a slug.
     * @return string The generated slug.
     */
    public function generateSlug(string $string): string
    {
        // Convert to lowercase, replace non-alphanumeric characters with hyphens, and remove extra hyphens.
        return preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim($string)));
    }

    /**
     * Converts a string to CamelCase format.
     *
     * This method converts a string to CamelCase (e.g., "my_string" becomes "MyString").
     *
     * @param string $string The string to convert.
     * @return string The string in CamelCase format.
     */
    public function toCamelCase(string $string): string
    {
        // Convert underscores or hyphens to spaces, capitalize each word, and remove spaces.
        $result = str_replace(['-', '_'], ' ', $string);
        $result = ucwords($result);
        return str_replace(' ', '', lcfirst($result));
    }

    /**
     * Converts a string to snake_case format.
     *
     * This method converts a string to snake_case (e.g., "MyString" becomes "my_string").
     *
     * @param string $string The string to convert.
     * @return string The string in snake_case format.
     */
    public function toSnakeCase(string $string): string
    {
        // Replace spaces and capitalize letters, then convert to lowercase and join with underscores.
        $result = preg_replace('/([a-z])([A-Z])/', '$1_$2', $string);
        return strtolower(str_replace(' ', '_', $result));
    }

    /**
     * Converts a string to kebab-case format.
     *
     * This method converts a string to kebab-case (e.g., "MyString" becomes "my-string").
     *
     * @param string $string The string to convert.
     * @return string The string in kebab-case format.
     */
    public function toKebabCase(string $string): string
    {
        // Convert spaces to hyphens, capitalize letters, and then convert to lowercase.
        $result = preg_replace('/([a-z])([A-Z])/', '$1-$2', $string);
        return strtolower(str_replace(' ', '-', $result));
    }

    /**
     * Truncates a string to a specified length and appends an ellipsis if the string exceeds the length.
     *
     * This method truncates the string to a certain length and adds an ellipsis ("...") to indicate
     * that the string has been cut off, if necessary.
     *
     * @param string $string The string to truncate.
     * @param int $length The maximum length of the truncated string.
     * @param string $ellipsis The string to append when truncating (default is '...').
     * @return string The truncated string with ellipsis.
     */
    public function truncate(string $string, int $length, string $ellipsis = '...'): string
    {
        if (strlen($string) > $length) {
            return substr($string, 0, $length - strlen($ellipsis)) . $ellipsis;
        }
        return $string;
    }

    /**
     * Pads a string to a specified length with a given character.
     *
     * This method pads a string to a desired length. If the string is shorter than the specified
     * length, it adds the given padding character to the left or right (default is the right).
     *
     * @param string $string The string to pad.
     * @param int $length The length to pad the string to.
     * @param string $padChar The character to use for padding (default is a space).
     * @param int $direction The direction to pad (0 for both sides, 1 for right, 2 for left).
     * @return string The padded string.
     */
    public function pad(string $string, int $length, string $padChar = ' ', int $direction = STR_PAD_RIGHT): string
    {
        return str_pad($string, $length, $padChar, $direction);
    }
}