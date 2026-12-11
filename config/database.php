<?php

declare(strict_types=1);

/**
 * TechCare - Configuration de la connexion MySQL.
 */

final class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {

            $host = getenv('DB_HOST');
            $port = getenv('DB_PORT') ?: '3306';
            $database = getenv('DB_DATABASE');
            $username = getenv('DB_USERNAME');
            $password = getenv('DB_PASSWORD');

            if (!$host || !$database || !$username || $password === false) {
                throw new RuntimeException(
                    'Configuration MySQL incomplete.'
                );
            }

            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];

            try {
                self::$connection = new PDO(
                    $dsn,
                    $username,
                    $password,
                    $options
                );
            } catch (PDOException $exception) {

                error_log(
                    'Erreur MySQL : ' . $exception->getMessage()
                );

                throw new RuntimeException(
                    'Impossible de se connecter a la base de donnees.'
                );
            }
        }

        return self::$connection;
    }
}
