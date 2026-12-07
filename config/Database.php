<?php

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database
{
    private ?PDO $connection = null;

    public function __construct(
        private string $host = '127.0.0.1',
        private string $dbName = 'pbo_pertemuan_11',
        private string $username = 'root',
        private string $password = '',
        private string $charset = 'utf8mb4',
    ) {
    }

    public function getConnection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";

        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new PDOException('Koneksi database gagal: ' . $e->getMessage(), (int) $e->getCode(), $e);
        }

        return $this->connection;
    }
}
