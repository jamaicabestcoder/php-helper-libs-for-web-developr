<?php
declare(strict_types=1);

namespace Modular\Helpers;


class PostValidator
{
    /**
     * @var array The POST data to validate
     */
    private array $postData;

    /**
     * @var array Errors encountered during validation
     */
    private array $errors = [];

    /**
     * Constructor to initialize POST data.
     *
     * @param array $postData The HTTP POST data to validate.
     */
    public function __construct(array $postData)
    {
        $this->postData = $postData;
    }

    /**
     * Checks if a specific field exists and is not empty.
     *
     * @param string $field The field name to check.
     * @param string|null $errorMessage Custom error message (optional).
     * @return self
     */
    public function required(string $field, ?string $errorMessage = null): self
    {
        if (empty($this->postData[$field])) {
            $this->errors[$field] = $errorMessage ?? "$field is required.";
        }

        return $this;
    }

    /**
     * Validates that a field is a valid email address.
     *
     * @param string $field The field name to validate.
     * @param string|null $errorMessage Custom error message (optional).
     * @return self
     */
    public function email(string $field, ?string $errorMessage = null): self
    {
        if (!filter_var($this->postData[$field] ?? '', FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $errorMessage ?? "$field must be a valid email address.";
        }

        return $this;
    }

    /**
     * Validates that a field is a valid URL.
     *
     * @param string $field The field name to validate.
     * @param string|null $errorMessage Custom error message (optional).
     * @return self
     */
    public function url(string $field, ?string $errorMessage = null): self
    {
        if (!filter_var($this->postData[$field] ?? '', FILTER_VALIDATE_URL)) {
            $this->errors[$field] = $errorMessage ?? "$field must be a valid URL.";
        }

        return $this;
    }

    /**
     * Validates a field against a custom regular expression pattern.
     *
     * @param string $field The field name to validate.
     * @param string $pattern The regex pattern to match.
     * @param string|null $errorMessage Custom error message (optional).
     * @return self
     */
    public function match(string $field, string $pattern, ?string $errorMessage = null): self
    {
        if (!preg_match($pattern, $this->postData[$field] ?? '')) {
            $this->errors[$field] = $errorMessage ?? "$field does not match the required pattern.";
        }

        return $this;
    }

    /**
     * Sanitizes a field by removing unwanted characters.
     *
     * @param string $field The field name to sanitize.
     * @param int $filter A PHP filter constant for sanitization.
     * @return self
     */
    public function sanitize(string $field, int $filter = FILTER_SANITIZE_FULL_SPECIAL_CHARS): self
    {
        if (isset($this->postData[$field])) {
            $this->postData[$field] = filter_var($this->postData[$field], $filter);
        }

        return $this;
    }

    /**
     * Retrieves the sanitized POST data.
     *
     * @return array The sanitized POST data.
     */
    public function getData(): array
    {
        return $this->postData;
    }

    /**
     * Checks if the validation passed.
     *
     * @return bool True if there are no validation errors, otherwise false.
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Retrieves validation errors.
     *
     * @return array An associative array of validation errors.
     */
    public function errors(): array
    {
        return $this->errors;
    }
}