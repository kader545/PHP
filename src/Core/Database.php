<?php
declare(strict_types=1);

namespace Foncier\Core;

use PDO;
use PDOException;
use PDOStatement;

/**
 * Connexion PostgreSQL avec PDO
 * 
 * Utilisé pour les requêtes locales (reporting, cache local).
 * Les mutations métier passent toujours par l'API FastAPI (ApiClient).
 */
class Database
{
    private PDO $pdo;
    private static ?Database $instance = null;

    public function __construct(
        string $host,
        int    $port,
        string $database,
        string $username,
        string $password,
    ) {
        $dsn = "pgsql:host={$host};port={$port};dbname={$database}";

        try {
            $this->pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_STRINGIFY_FETCHES  => false,
            ]);
            // Activer les extensions PostGIS
            $this->pdo->exec("SET search_path TO public, postgis;");
        } catch (PDOException $e) {
            throw new \RuntimeException("Connexion DB impossible: " . $e->getMessage(), 500);
        }
    }

    /**
     * Exécuter une requête préparée et retourner tous les résultats
     */
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Exécuter une requête et retourner le premier résultat
     */
    public function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Exécuter une requête sans retour (INSERT/UPDATE/DELETE)
     */
    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Transaction PDO
     */
    public function transaction(callable $callback): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $result = $callback($this);
            $this->pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}
