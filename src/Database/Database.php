<?php

namespace App\Database;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?PDO $connection = null;

    // Retourne toujours la même connexion PDO (créée une seule fois)
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $config = require __DIR__ . '/../../config/database.php';
            self::$connection = self::connect($config);
        }

        return self::$connection;
    }

    public static function connect(array $config): PDO
    {
        $dsn = 'mysql:host=' . $config['host']
            . ';port=' . $config['port']
            . ';dbname=' . $config['name']
            . ';charset=utf8mb4';

        try {
            return new PDO($dsn, $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            // Le détail technique va dans les logs, jamais à l'écran de l'utilisateur
            error_log($e->getMessage());

            throw new RuntimeException('Connexion a la base impossible.');
        }
    }
}