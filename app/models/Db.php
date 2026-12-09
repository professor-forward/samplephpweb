<?php

namespace Samplephp;

// One place to talk to Postgres.
//
// By default we connect to the samplephpweb database on localhost.
// Point somewhere else with DATABASE_URL, for example
//   DATABASE_URL="postgresql://me:secret@db.example.com:5432/samplephpweb" ./bin/server
class Db
{
    private static $conn = null;

    public static function connect()
    {
        if (self::$conn !== null) {
            return self::$conn;
        }

        if (!function_exists("pg_connect")) {
            self::fail("PHP is missing the pgsql extension. Check with: php -m | grep pgsql");
        }

        $url = getenv("DATABASE_URL") ?: "host=localhost port=5432 dbname=samplephpweb";
        $conn = @pg_connect($url);

        if ($conn === false) {
            $error = error_get_last()["message"] ?? "unknown error";
            self::fail("Unable to connect to Postgres. Did you run ./bin/db/create?\n\n{$error}");
        }

        return self::$conn = $conn;
    }

    // Run a query with $1, $2... placeholders and return every row.
    public static function all(string $sql, array $params = []): array
    {
        $conn = self::connect();
        $result = pg_query_params($conn, $sql, $params);
        return pg_fetch_all($result) ?: [];
    }

    private static function fail(string $message)
    {
        http_response_code(500);
        echo "<pre>" . htmlspecialchars($message) . "</pre>";
        exit;
    }
}
