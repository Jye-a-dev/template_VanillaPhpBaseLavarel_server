<?php

function envValue(string $key, ?string $default = null): ?string
{
    static $loaded = false;

    if (!$loaded) {
        $envPath = __DIR__ . '/../.env';

        if (is_file($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines ?: [] as $line) {
                $line = trim($line);

                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }

                [$name, $value] = explode('=', $line, 2);
                $_ENV[trim($name)] = trim($value, " \t\n\r\0\x0B\"'");
            }
        }

        $loaded = true;
    }

    return $_ENV[$key] ?? $default;
}

function databaseConfig(): array
{
    return [
        'connection' => envValue('DB_CONNECTION', 'mysql'),
        'dsn' => envValue('DB_DSN'),
        'host' => envValue('DB_HOST', '127.0.0.1'),
        'port' => envValue('DB_PORT', '3306'),
        'database' => envValue('DB_DATABASE', 'pure_php_api'),
        'username' => envValue('DB_USERNAME', 'root'),
        'password' => envValue('DB_PASSWORD', ''),
        'charset' => envValue('DB_CHARSET', 'utf8mb4'),
        'sqlite_path' => envValue('DB_SQLITE_PATH', __DIR__ . '/../database.sqlite'),
    ];
}

function databaseConnection(): PDO
{
    $config = databaseConfig();

    $dsn = $config['dsn'] ?: databaseDsn($config);

    return new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

function databaseDsn(array $config): string
{
    return match ($config['connection']) {
        'mysql' => sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        ),
        'pgsql' => sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $config['host'],
            $config['port'],
            $config['database']
        ),
        'sqlite' => sprintf('sqlite:%s', $config['sqlite_path']),
        'sqlsrv' => sprintf(
            'sqlsrv:Server=%s,%s;Database=%s',
            $config['host'],
            $config['port'],
            $config['database']
        ),
        default => throw new InvalidArgumentException("Unsupported DB_CONNECTION: {$config['connection']}"),
    };
}

function databaseStatus(): array
{
    try {
        $pdo = databaseConnection();
        $config = databaseConfig();

        return [
            'connected' => true,
            'connection' => $config['connection'],
            'driver' => $pdo->getAttribute(PDO::ATTR_DRIVER_NAME),
            'message' => 'Database connected successfully',
        ];
    } catch (Throwable $exception) {
        return [
            'connected' => false,
            'connection' => databaseConfig()['connection'],
            'message' => $exception->getMessage(),
        ];
    }
}
