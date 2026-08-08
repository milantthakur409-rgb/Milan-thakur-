<?php
/**
 * PDO database connection (singleton). Prepared statements only.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function db(?PDO $inject = null): PDO
{
    static $pdo = null;
    // Dependency injection hook (used by tests / demo bootstraps).
    if ($inject instanceof PDO) {
        $pdo = $inject;
        return $pdo;
    }
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        http_response_code(500);
        if (SITE_ENV === 'development') {
            exit('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES));
        }
        exit('Service temporarily unavailable. Please try again later.');
    }
    return $pdo;
}

/** Fetch all rows for a query. */
function db_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Fetch a single row (or null). */
function db_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Run an INSERT/UPDATE/DELETE, return affected rows. */
function db_exec(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}
