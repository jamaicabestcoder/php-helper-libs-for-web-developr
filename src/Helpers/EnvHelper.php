<?php
declare(strict_types=1);

namespace Modular\Helpers;


class EnvHelper
{
    public static function const( string $envFile = _dirRoot. '/confs/.env')
    {
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                // Skip comments
                if (strpos(trim($line), '#') === 0) {
                    continue;
                }

                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value, " \t\n\r\0\x0B\"'");

                // Put in environment
                putenv("$name=$value");
                $_ENV[$name] = $value;
            }
        }
    }
}
