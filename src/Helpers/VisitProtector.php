<?php
declare(strict_types=1);

namespace Modular\Helpers;


/**
 * Class VisitProtector
 *
 * Protects your application against abusive or bot-like visits using:
 * - IP-based rate limiting
 * - Suspicious User-Agent header detection
 * - Logging of potential abuse
 *
 * @package Core\Helpers
 */
class VisitProtector
{
    /**
     * Rate limiter instance to restrict request frequency.
     *
     * @var RateLimiter
     */
    private RateLimiter $rateLimiter;

    /**
     * Logger for suspicious or blocked requests.
     *
     * @var SuspiciousLogger
     */
    private SuspiciousLogger $logger;

    /**
     * VisitProtector constructor.
     *
     * Initializes rate limiter and logger.
     */
    public function __construct()
    {
        // Allow up to 100 requests per IP per hour
        $this->rateLimiter = new RateLimiter(100, 3600);
        $this->logger = new SuspiciousLogger();
    }

    /**
     * Runs all protection checks: rate limiting and header inspection.
     *
     * If the client is blocked, the method ends execution with a 403 response.
     *
     * @return void
     */
    public function protect(): void
    {
        $clientId = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if ($this->rateLimiter->isRateLimited($clientId)) {
            $this->logger->log('rate_limit_exceeded', ['ip' => $clientId]);
            $this->denyAccess();
        }
        if ($this->isSuspiciousRequest()) {
            $this->logger->log('suspicious_header', [
                'ip' => $clientId,
                'ua' => $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]);
            $this->denyAccess();
        }
    }

    /**
     * Determines if the request has a suspicious or missing User-Agent.
     *
     * @return bool True if the request appears suspicious, false otherwise.
     */
    private function isSuspiciousRequest(): bool
    {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        return empty($ua) || preg_match('/bot|crawl|curl|python/i', $ua);
    }

    /**
     * Blocks access to the client and sends a 403 response.
     *
     * Uses BaseController's abort() method if available, or falls back to raw HTML.
     *
     * @param string $reason The message to show to the blocked user.
     *
     * @return void
     */
    private function denyAccess(string $reason = "Access denied"): void
    {
            HttpResponse::sendHtmlResponse("<h1>Error 403</h1><p>$reason</p>", 403);
        exit;
    }
}
