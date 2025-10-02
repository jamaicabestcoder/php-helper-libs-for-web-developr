<?php

namespace Modular\Exceptions;

use Modular\Helpers\HttpResponse;


/**
 * ErrorHandler class
 * 
 * Handles PHP errors, exceptions, and shutdown events for the application. 
 * Provides detailed error reporting in development and logs errors in production.
 * 
 * @package Core\Exceptions
 */
class ErrorHandler
{
    /**
     * Registers custom error, exception, and shutdown handlers for the application.
     * Sets error reporting level and display/log settings based on environment.
     *
     * @return void
     */
    public static function register(): void
    {
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);

        error_reporting(E_ALL);
        ini_set('display_errors', $_ENV['APP_ENV'] === 'development' ? '1' : '0');
        ini_set('log_errors', '1');
    }

    /**
     * Custom error handler. Converts PHP errors to ErrorException for unified exception handling.
     *
     * @param int    $errno   The level of the error raised.
     * @param string $errstr  The error message.
     * @param string $errfile The filename where the error was raised.
     * @param int    $errline The line number where the error was raised.
     *
     * @throws \ErrorException
     * @return void
     */
    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): void
    {
        if (!(error_reporting() & $errno)) {
            return;
        }

        throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
    }

    /**
     * Custom exception handler. Renders exception details based on environment.
     *
     * @param \Throwable $exception The uncaught exception.
     *
     * @return void
     */
    public static function handleException(\Throwable $exception): void
    {
        if ($_ENV['APP_ENV'] === 'development') {
            
            self::renderDev($exception);
        } else {
            self::renderProd($exception);
            
        }
    }

    /**
     * Shutdown handler. Handles fatal errors that occur during script shutdown.
     * Converts fatal errors to ErrorException and passes to exception handler.
     *
     * @return void
     */
    public static function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            self::handleException(new \ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line']));
        }
    }

    /**
     * Renders detailed exception information as JSON for development environment.
     * Includes error message, file, line, and stack trace.
     *
     * @param \Throwable $e The uncaught exception.
     *
     * @return void
     */
    protected static function renderDev(\Throwable $e): void
    {
        $data = [
            'error' => 'Uncaught Exception',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => explode("\n", $e->getTraceAsString()),
        ];

        HttpResponse::sendJsonResponse($data, 500);
    }

    /**
     * Handles exceptions in production environment.
     * Logs error details to file and sends generic error response to client.
     *
     * @param \Throwable $e The uncaught exception.
     *
     * @return void
     */
    protected static function renderProd(\Throwable $e): void
    {
        $logDir = _dirRoot . '/storage/logs';
        $logFile = $logDir . '/error.log';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logMessage = "[" . date('Y-m-d H:i:s') . "] ";
        $logMessage .= "Exception: {$e->getMessage()} in {$e->getFile()} on line {$e->getLine()}\n";
        $logMessage .= "Trace:\n" . $e->getTraceAsString() . "\n\n";

        file_put_contents($logFile, $logMessage, FILE_APPEND);

        self::abort(500);
    }

    /**
     * Aborts the request with the given HTTP status code.
     * Sends a generic error response to the client and terminates execution.
     *
     * @param int $code HTTP status code to send.
     *
     * @return void
     */
    private static function abort(int $code): void
    {
        HttpResponse::setStatusCode($code);
        HttpResponse::sendJsonResponse(['status' => 'time-out', 'message' => "server time out."], $code);
        exit;
    }
}
