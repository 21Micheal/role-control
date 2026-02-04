<?php

class DB
{
    private static PDO $pdo;

    public static function init(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function execute(string $sql, array $params = []): bool
    {
        return self::query($sql, $params)->rowCount() > 0;
    }

    public static function prepare(string $sql): PDOStatement
    {
        return self::$pdo->prepare($sql);
    }

    public static function beginTransaction(): void
    {
        self::$pdo->beginTransaction();
    }

    public static function commit(): void
    {
        self::$pdo->commit();
    }

    public static function rollback(): void
    {
        self::$pdo->rollBack();
    }
    public static function connect(): PDO
    {
        return self::$pdo;
    }

    public static function connection(): PDO
    {
        return self::$pdo;
    }

    public static function pdo(): PDO
    {
        return self::$pdo;
    }
}
