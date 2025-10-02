<?php
declare(strict_types=1);

namespace Modular\Helpers;

class DeviceTracker
{
    private string $cookieName = 'device_id';
    private int $cookieLifetime = 86400 * 30; // 30 days
    private Fingerprinter $fingerprinter;

    public function __construct(Fingerprinter $fingerprinter)
    {
        $this->fingerprinter = $fingerprinter;
    }

    public function track(string $identifier): void
    {
        $id = $this->fingerprinter->createFingerprint();
        setcookie(
            $this->cookieName,
            $id,
            time() + $this->cookieLifetime,
            '/',
            '',
            true,
            true
        );
    }
}