<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client;
use MongoDB\Database as MongoDatabase;

final class MongoDBConnection
{
    private static ?Client $client = null;

    public static function getDatabase(): MongoDatabase
    {
        $host = getenv('MONGO_HOST');
        $port = getenv('MONGO_PORT') ?: '27017';
        $database = getenv('MONGO_DATABASE');
        $username = getenv('MONGO_USERNAME');
        $password = getenv('MONGO_PASSWORD');

        if (
            !$host ||
            !$database ||
            !$username ||
            !$password
        ) {
            throw new RuntimeException(
                'Configuration MongoDB incomplete.'
            );
        }

        if (self::$client === null) {

            $uri = sprintf(
                'mongodb://%s:%s@%s:%s/',
                rawurlencode($username),
                rawurlencode($password),
                $host,
                $port
            );

            self::$client = new Client(
                $uri,
                [
                    'authSource' => getenv('MONGO_AUTH_SOURCE') ?: 'techcare',
                    'serverSelectionTimeoutMS' => 5000,
                    'connectTimeoutMS' => 5000
                ]
            );
        }

        return self::$client->selectDatabase($database);
    }
}