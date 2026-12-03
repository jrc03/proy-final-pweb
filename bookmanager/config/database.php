<?php

declare(strict_types=1);

final class Database
{
    private string $host;
    private string $port;
    private string $name;
    private string $user;
    private string $password;
    private ?PDO $connection = null;

    public function __construct()
    {
        $localFile = __DIR__ . '/database.local.php';
        $local = is_file($localFile) ? require $localFile : [];

        $this->host = $this->setting($local, 'host', '127.0.0.1');
        $this->port = $this->setting($local, 'port', '3306');
        $this->name = $this->setting($local, 'name', 'dblibreria');
        $this->user = $this->setting($local, 'user', 'root');
        $this->password = $this->setting($local, 'password', '');
    }

    public function getConnection(): PDO
    {
        if ($this->connection === null) {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->name};charset=utf8mb4";
            $this->connection = new PDO($dsn, $this->user, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return $this->connection;
    }

    private function setting(array $local, string $key, string $default): string
    {
        $environment = getenv('BOOKMANAGER_DB_' . strtoupper($key));

        return $environment === false ? (string) ($local[$key] ?? $default) : $environment;
    }
}
