<?php
/**
 * MySQL Database Connection Configuration
 *
 * Credentials are read from the server-side .env file (keys DB_HOST, DB_NAME,
 * DB_USER, DB_PASSWORD) when they are not already present in the runtime
 * environment. Falls back to local-development defaults (root / empty) only
 * when no .env file or environment variable supplies them.
 */

/**
 * Parses a .env file and exposes its KEY=VALUE pairs through getenv()/$_ENV
 * without overwriting variables that are already set in the runtime environment.
 */
function loadEnvFile(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if ($key === '' || getenv($key) !== false) {
            continue;
        }

        // Strip a single layer of matching surrounding quotes.
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = substr($value, -1);
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
    }
}

// Load credentials from the nearest .env file (site directory first).
foreach ([
    dirname(dirname(dirname(__DIR__))) . '/.env', // site directory (above public_html)
    dirname(dirname(__DIR__)) . '/.env',          // public_html
    dirname(__DIR__) . '/.env',                    // demo/
    __DIR__ . '/.env',                             // demo/includes/
] as $envCandidate) {
    loadEnvFile($envCandidate);
}

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'ritwik_portfolio');
define('DB_USER', getenv('DB_USER') ?: 'root');

// The .env file uses DB_PASSWORD; accept DB_PASS too for local setups.
$dbPass = getenv('DB_PASS');
if ($dbPass === false) {
    $dbPass = getenv('DB_PASSWORD');
}
define('DB_PASS', $dbPass !== false ? $dbPass : '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a shared PDO connection to the MySQL database.
 *
 * @throws PDOException when the database server or schema cannot be reached.
 */
function getDbConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
