<?php
declare(strict_types=1);

namespace Modular\Helpers;

use DateTime;
use DateTimeZone;
use Exception;

/**
 * Class DateTimeHelper
 *
 * Provides utility methods for working with dates and times. 
 * Includes functions for formatting dates, manipulating time zones, 
 * and calculating durations or differences between dates.
 */
class DateTimeHelper
{
    /**
     * Formats a DateTime object to a specific format.
     *
     * @param \DateTime $date The DateTime object to format.
     * @param string $format The desired format (e.g., 'Y-m-d H:i:s').
     * @return string The formatted date.
     * @throws \Exception If the provided DateTime object is invalid.
     */
    public function formatDate(\DateTime $date, string $format): string
    {
        return $date->format($format);
    }

    /**
     * Converts a DateTime object to a different time zone.
     *
     * @param \DateTime $date The DateTime object to convert.
     * @param string $targetTimeZone The target time zone (e.g., 'UTC', 'America/New_York').
     * @return \DateTime The DateTime object in the new time zone.
     * @throws \Exception If the provided DateTime object or time zone is invalid.
     */
    public function convertTimeZone(\DateTime $date, string $targetTimeZone): \DateTime
    {
        $targetZone = new DateTimeZone($targetTimeZone);
        $date->setTimezone($targetZone);
        return $date;
    }

    /**
     * Calculates the difference between two DateTime objects.
     *
     * @param \DateTime $startDate The start date.
     * @param \DateTime $endDate The end date.
     * @return \DateInterval The difference between the two dates as a DateInterval object.
     * @throws \Exception If the provided DateTime objects are invalid.
     */
    public function calculateDateDifference(\DateTime $startDate, \DateTime $endDate): \DateInterval
    {
        return $startDate->diff($endDate);
    }

    /**
     * Calculates the duration between two DateTime objects in seconds.
     *
     * @param \DateTime $startDate The start date.
     * @param \DateTime $endDate The end date.
     * @return int The duration in seconds.
     * @throws \Exception If the provided DateTime objects are invalid.
     */
    public function calculateDurationInSeconds(\DateTime $startDate, \DateTime $endDate): int
    {
        $interval = $startDate->diff($endDate);
        $durationInSeconds = $interval->days * 86400 + $interval->h * 3600 + $interval->i * 60 + $interval->s;
        return $durationInSeconds;
    }

    /**
     * Adds a specific duration (e.g., days, months, years) to a DateTime object.
     *
     * @param \DateTime $date The DateTime object to manipulate.
     * @param string $interval The interval to add (e.g., '+1 day', '+2 months').
     * @return \DateTime The updated DateTime object.
     * @throws \Exception If the interval is invalid.
     */
    public function addDuration(\DateTime $date, string $interval): \DateTime
    {
        $date->modify($interval);
        return $date;
    }

    /**
     * Subtracts a specific duration (e.g., days, months, years) from a DateTime object.
     *
     * @param \DateTime $date The DateTime object to manipulate.
     * @param string $interval The interval to subtract (e.g., '-1 day', '-2 months').
     * @return \DateTime The updated DateTime object.
     * @throws \Exception If the interval is invalid.
     */
    public function subtractDuration(\DateTime $date, string $interval): \DateTime
    {
        $date->modify($interval);
        return $date;
    }

    /**
     * Converts a string to a DateTime object.
     *
     * @param string $dateString The date string (e.g., '2025-01-25').
     * @param string $timeZone The time zone (e.g., 'UTC', 'America/New_York').
     * @return \DateTime The DateTime object representing the string.
     * @throws \Exception If the date string or time zone is invalid.
     */
    public function createDateFromString(string $dateString, string $timeZone = 'UTC'): \DateTime
    {
        $zone = new DateTimeZone($timeZone);
        $date = new DateTime($dateString, $zone);
        return $date;
    }
}
