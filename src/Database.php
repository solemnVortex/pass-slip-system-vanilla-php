<?php

namespace OCDPassSlip;

use PDO;
use PDOException;
use Dotenv\Dotenv;

class Database
{
    private static $connection = null;

    private function __construct()
    {
        try {
            $env = Dotenv::createImmutable(dirname(__FILE__, 2));
            $env->load();
            $host = $_ENV["DATABASE_HOST"];
            $user = $_ENV["DATABASE_USER"];
            $databaseName = $_ENV["DATABASE_NAME"];
            $password = $_ENV["DATABASE_PASSWORD"];

            static::$connection = new PDO("mysql:host=$host;dbname=$databaseName", $user, $password, [
                PDO::ATTR_PERSISTENT => true
            ]);

            static::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            static::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    public static function getConnection(): PDO
    {
        if (static::$connection === null) {
            new self();
        }

        return static::$connection;
    }
}
