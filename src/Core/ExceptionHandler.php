<?php
declare(strict_types=1);

namespace Foncier\Core;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Formatter\JsonFormatter;

/**
 * Gestionnaire global des exceptions
 */
class ExceptionHandler
{
    private static Logger $logger;

    public static function register(bool $debug = false): void
    {
        self::$logger = new Logger('foncier');
        $handler = new StreamHandler(
            __DIR__ . '/../../storage/logs/app.log',
            Logger::DEBUG
        );
        $handler->setFormatter(new JsonFormatter());
        self::$logger->pushHandler($handler);

        set_exception_handler(function (\Throwable $e) use ($debug) {
            self::handle($e, $debug);
        });

        set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline) {
            throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
        });
    }

    public static function handle(\Throwable $e, bool $debug = false): void
    {
        $status  = $e instanceof ApiException ? $e->getStatusCode() : 500;
        $message = $e->getMessage();

        // Logger l'erreur
        self::$logger->error($message, [
            'exception' => get_class($e),
            'file'      => $e->getFile(),
            'line'      => $e->getLine(),
            'trace'     => $debug ? $e->getTraceAsString() : null,
        ]);

        // Répondre en JSON si requête API, sinon en HTML
        $isApi = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')
               || ($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json';

        http_response_code($status);

        if ($isApi) {
            header('Content-Type: application/json');
            echo json_encode([
                'error'  => $message,
                'status' => $status,
                'debug'  => $debug ? [
                    'exception' => get_class($e),
                    'file'      => $e->getFile(),
                    'line'      => $e->getLine(),
                ] : null,
            ]);
        } else {
            include __DIR__ . '/../../resources/views/errors/' . $status . '.php';
        }
    }
}
