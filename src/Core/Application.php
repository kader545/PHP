<?php
declare(strict_types=1);

namespace Foncier\Core;

/**
 * Noyau applicatif FONCIER+
 * Gère le cycle de vie de la requête HTTP
 */
class Application
{
    private Router    $router;
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
        $this->router    = new Router($container);

        // Enregistrer les services de base
        $this->registerCoreServices();
    }

    private function registerCoreServices(): void
    {
        $this->container->singleton(
            Database::class,
            fn () => new Database(
                host:     $_ENV['DB_HOST'],
                port:     (int)($_ENV['DB_PORT'] ?? 5432),
                database: $_ENV['DB_DATABASE'],
                username: $_ENV['DB_USERNAME'],
                password: $_ENV['DB_PASSWORD'],
            )
        );

        $this->container->singleton(
            JwtService::class,
            fn () => new JwtService(
                secret:    $_ENV['JWT_SECRET'],
                algorithm: $_ENV['JWT_ALGORITHM'] ?? 'HS256',
                expireHours: (int)($_ENV['JWT_EXPIRE_HOURS'] ?? 2),
            )
        );

        $this->container->singleton(
            ApiClient::class,
            fn () => new ApiClient(
                baseUrl: $_ENV['API_BASE_URL'],
                timeout: (int)($_ENV['API_TIMEOUT'] ?? 30),
            )
        );
    }

    public function getRouter(): Router
    {
        return $this->router;
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        $this->router->dispatch($method, $uri);
    }
}
