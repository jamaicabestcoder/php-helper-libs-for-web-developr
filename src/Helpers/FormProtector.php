<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class FormProtector
 *
 * Provides protection against spam or bot-submitted forms using:
 * - Honeypot field detection
 * - Timing analysis (human-like delay)
 * - Device fingerprinting
 * - Logging suspicious activity
 *
 * @package Modular\Core\Helpers
 */
class FormProtector
{
    /**
     * Used to generate a unique fingerprint for the user's device/browser.
     *
     * @var Fingerprinter
     */
    private Fingerprinter $fingerprinter;

    /**
     * Used to log suspicious or blocked form activity.
     *
     * @var SuspiciousLogger
     */
    private SuspiciousLogger $logger;

    /**
     * FormProtector constructor.
     *
     * Initializes the Fingerprinter and Logger.
     */
    public function __construct()
    {
        $this->fingerprinter = new Fingerprinter();
        $this->logger = new SuspiciousLogger();
    }

    /**
     * Validates form submission using various anti-spam techniques.
     *
     * @param array $postData The POST data from the submitted form.
     * 
     * @return bool Returns true if the form passes all validation checks, false otherwise.
     */
    public function validate(array $postData): bool
    {
        $clientId = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!empty($postData['website_url'])) {
            $this->logger->log('honeypot_triggered', ['ip' => $clientId]);
            return false;
        }
        if (($postData['form_load_time'] ?? 0) < 3) {
            $this->logger->log('form_submitted_too_fast', ['ip' => $clientId]);
            return false;
        }
        $fingerprint = $this->fingerprinter->createFingerprint();
        $this->logger->log('form_submission', [
            'ip' => $clientId,
            'fingerprint' => $fingerprint
        ]);
        return true;
    }
}
