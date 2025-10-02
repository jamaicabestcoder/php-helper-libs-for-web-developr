<?php

declare(strict_types=1);

namespace Modular\Helpers;

class GetValidator
{
    /**
     * @var array The GET data to validate
     */
    private array $getData;

    /**
     * @var array Errors encountered during validation
     */
    private array $errors = [];

    /**
     * Constructor to initialize GET data.
     *
     * @param array $getData The HTTP GET data to validate.
     */
    public function __construct(array $getData)
    {
        $this->getData = $getData;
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
        if (empty($this->getData[$field])) {
            $this->errors[$field] = $errorMessage ?? "$field is required.";
        }

        return $this;
    }

    /**
     * Validates that a field is a valid integer.
     *
     * @param string $field The field name to validate.
     * @param string|null $errorMessage Custom error message (optional).
     * @return self
     */
    public function integer(string $field, ?string $errorMessage = null): self
    {
        if (!filter_var($this->getData[$field] ?? '', FILTER_VALIDATE_INT)) {
            $this->errors[$field] = $errorMessage ?? "$field must be a valid integer.";
        }

        return $this;
    }

    /**
     * Validates that a field is a valid float.
     *
     * @param string $field The field name to validate.
     * @param string|null $errorMessage Custom error message (optional).
     * @return self
     */
    public function float(string $field, ?string $errorMessage = null): self
    {
        if (!filter_var($this->getData[$field] ?? '', FILTER_VALIDATE_FLOAT)) {
            $this->errors[$field] = $errorMessage ?? "$field must be a valid float.";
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
        if (!filter_var($this->getData[$field] ?? '', FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $errorMessage ?? "$field must be a valid email address.";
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
        if (!preg_match($pattern, $this->getData[$field] ?? '')) {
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
    public function sanitize(string $field, int $filter = FILTER_SANITIZE_STRING): self
    {
        if (isset($this->getData[$field])) {
            $this->getData[$field] = filter_var($this->getData[$field], $filter);
        }

        return $this;
    }

    /**
     * Retrieves the sanitized GET data.
     *
     * @return array The sanitized GET data.
     */
    public function getData(): array
    {
        return $this->getData;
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

// Example Usage
// $validator = new GetValidator($_GET);
// $validator->required('id')->integer('id')->required('email')->email('email');
// if ($validator->passes()) {
//     $data = $validator->getData();
//     echo "Valid data:";
//     print_r($data);
// } else {
//     print_r($validator->errors());
// }
