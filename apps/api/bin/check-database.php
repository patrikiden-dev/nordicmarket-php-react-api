<?php

declare(strict_types=1);

use NordicMarket\Shared\Config\AppConfig;
use NordicMarket\Shared\Config\ConfigException;
use NordicMarket\Shared\Config\EnvFile;
use NordicMarket\Shared\Database\ConnectionFactory;
use NordicMarket\Shared\Database\DatabaseException;

require dirname(__DIR__) . '/vendor/autoload.php';

try {
    $config = AppConfig::fromArray(EnvFile::read(dirname(__DIR__) . '/.env'));
    $pdo = new ConnectionFactory($config->database)->create();

    echo 'Connected to MariaDB ', $pdo->query('SELECT VERSION()')->fetchColumn(), PHP_EOL;
    echo 'Products: ', $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(), PHP_EOL;

    $statement = $pdo->prepare(
        'SELECT p.id, t.title, pr.amount, pr.currency
           FROM product_translations t
           JOIN products p ON p.id = t.product_id
           JOIN locales l ON l.code = t.locale
      LEFT JOIN product_prices pr ON pr.product_id = p.id AND pr.currency = l.currency
          WHERE t.locale = :locale AND t.slug = :slug'
    );
    $statement->execute(['locale' => 'en-IE', 'slug' => 'blue-womens-handbag']);
    print_r($statement->fetch());

    echo 'Permissions:', PHP_EOL;

    foreach ($pdo->query('SHOW GRANTS')->fetchAll(PDO::FETCH_COLUMN) as $grant) {
        // Hide the password hash that MariaDB includes in this output.
        echo '  ', preg_replace("/IDENTIFIED .*$/", '(password hidden)', (string) $grant), PHP_EOL;
    }
} catch (ConfigException $exception) {
    echo 'Config error: ', $exception->getMessage(), PHP_EOL;
    exit(1);
} catch (DatabaseException $exception) {
    echo $exception->getMessage(), PHP_EOL;
    echo 'Reason: ', $exception->getPrevious()?->getMessage(), PHP_EOL;
    exit(1);
} catch (PDOException $exception) {
    echo 'Query failed: ', $exception->getMessage(), PHP_EOL;
    exit(1);
}