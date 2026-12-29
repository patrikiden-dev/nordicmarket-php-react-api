<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Database;

use NordicMarket\Shared\Config\DatabaseConfig;
use PDO;
use PDOException;

final readonly class ConnectionFactory
{
    public function __construct(private DatabaseConfig $config)
    {
    }

    public function create(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $this->config->host,
            $this->config->port,
            $this->config->name,
        );

        try {
            $pdo = new PDO($dsn, $this->config->user, $this->config->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,
                \Pdo\Mysql::ATTR_MULTI_STATEMENTS => false,
            ]);

            $pdo->exec(
                "SET SESSION time_zone = '+00:00',
                 SESSION sql_mode = 'STRICT_ALL_TABLES,ONLY_FULL_GROUP_BY,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'"
            );
        } catch (PDOException $exception) {
            throw new DatabaseException('Could not connect to the database.', 0, $exception);
        }

        return $pdo;
    }
}