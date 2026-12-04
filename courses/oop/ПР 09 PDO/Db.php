<?php
declare(strict_types=1);

final class Db
{
    private PDO $db;

    public function __construct()
    {
        $config = require __DIR__ . '/dbinfo.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            $config['dbname'],
        );
        $this->db = new PDO($dsn, $config['login'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function query(string $sql, array $params = []): array
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->columnCount() === 0 ? [] : $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll(string $table, string $sql = '', array $params = []): array
    {
        if (!preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', $table)) {
            throw new InvalidArgumentException('Некорректное имя таблицы');
        }

        return $this->query("SELECT * FROM `$table` " . $sql, $params);
    }

    public function getRow(string $table, string $sql = '', array $params = []): ?array
    {
        $rows = $this->getAll($table, $sql, $params);
        return $rows[0] ?? null;
    }
}
