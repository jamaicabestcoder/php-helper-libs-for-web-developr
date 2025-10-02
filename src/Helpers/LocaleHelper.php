<?php
declare(strict_types=1);

namespace Modular\Helpers;


use NumberFormatter;
use Exception;
use IntlDateFormatter;

/**
 * Class LocaleHelper
 *
 * Provides utility methods for managing date, currency, and numeric formatting for different locales.
 * Uses the DateTimeHelper class to handle date formatting and manipulation.
 */
class LocaleHelper
{
    /**
     * The DateTimeHelper instance for date-related operations.
     *
     * @var DateTimeHelper
     */
    private DateTimeHelper $dateTimeHelper;

    /**
     * LocaleHelper constructor.
     *
     * Initializes the LocaleHelper instance and creates an instance of DateTimeHelper.
     */
    public function __construct()
    {
        $this->dateTimeHelper = new DateTimeHelper();
    }

    /**
     * Formats a date according to the specified locale.
     *
     * @param \DateTime $date The DateTime object to format.
     * @param string $locale The locale code (e.g., 'en_US', 'fr_FR').
     * @param string $format The date format (e.g., 'short', 'medium', 'long').
     * @return string The formatted date according to the locale.
     * @throws \Exception If the locale is invalid or date formatting fails.
     */
    public function formatDateByLocale(\DateTime $date, string $locale, string $format = 'medium'): string
    {
        // Set the locale for date formatting
        $localeFormatter = new IntlDateFormatter(
            $locale,
            $this->getDateFormat($format),
            IntlDateFormatter::NONE
        );

        if (!$localeFormatter) {
            throw new Exception("Failed to initialize the date formatter.");
        }

        return $localeFormatter->format($date);
    }

    /**
     * Returns the appropriate date format constant for the given format type.
     *
     * @param string $format The format type (e.g., 'short', 'medium', 'long').
     * @return int The appropriate constant for IntlDateFormatter format.
     */
    private function getDateFormat(string $format): int
    {
        $formats = [
            'short' => IntlDateFormatter::SHORT,
            'medium' => IntlDateFormatter::MEDIUM,
            'long' => IntlDateFormatter::LONG,
        ];

        // Default to medium if the format is not recognized
        return $formats[$format] ?? IntlDateFormatter::MEDIUM;
    }

    /**
     * Formats a currency value according to the specified locale.
     *
     * @param float $amount The amount to format.
     * @param string $locale The locale code (e.g., 'en_US', 'fr_FR').
     * @return string The formatted currency string.
     * @throws \Exception If the locale is invalid or currency formatting fails.
     */
    public function formatCurrencyByLocale(float $amount, string $locale): string
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $this->getCurrencyCode($locale));
    }

    /**
     * Formats a number according to the specified locale.
     *
     * @param float $number The number to format.
     * @param string $locale The locale code (e.g., 'en_US', 'fr_FR').
     * @return string The formatted number.
     * @throws \Exception If the locale is invalid or number formatting fails.
     */
    public function formatNumberByLocale(float $number, string $locale): string
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::DECIMAL);
        return $formatter->format($number);
    }

    /**
     * Get the currency code for a specific locale.
     *
     * @param string $locale The locale code (e.g., 'en_US', 'fr_FR').
     * @return string The currency code for the locale (e.g., 'USD', 'EUR').
     */
    private function getCurrencyCode(string $locale): string
    {
        // Use the `Locale` class to retrieve the currency code
        $currency = localeconv();
        return $currency['int_curr_symbol'];
    }

    /**
     * Returns the current date formatted according to the specified locale.
     *
     * @param string $locale The locale code (e.g., 'en_US', 'fr_FR').
     * @param string $format The date format (e.g., 'short', 'medium', 'long').
     * @return string The formatted current date.
     * @throws \Exception If the locale or format is invalid.
     */
    public function getCurrentDateByLocale(string $locale, string $format = 'medium'): string
    {
        $date = new \DateTime();
        return $this->formatDateByLocale($date, $locale, $format);
    }
}