<?php
class MyConnection
{
    private ?PDO $pdo = null;
    private string $host;
    private string $user;
    private string $password;
    private string $database;
    private int $port;

    private static ?MyConnection $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->user = getenv('DB_USER') ?: 'superUsuario';
        $this->password = getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : '1234567890';
        $this->database = getenv('DB_NAME') ?: 'recetas_curiosas';
        $this->port = (int)(getenv('DB_PORT') ?: 3306);
    }

    public function connect(): PDO
    {
        if ($this->pdo === null) {
            SimpleLogger::getInstance()->info('Iniciando conexión PDO a MariaDB', [
                'clase' => static::class,
                'database' => $this->database
            ]);

            $hostsToTry = [$this->host];
            if ($this->host === '127.0.0.1') {
                $hostsToTry[] = 'localhost';
            } elseif ($this->host === 'localhost') {
                $hostsToTry[] = '127.0.0.1';
            }

            $lastException = null;
            foreach ($hostsToTry as $hostAttempt) {
                $dsn = "mysql:host={$hostAttempt};port={$this->port};dbname={$this->database};charset=utf8mb4";
                try {
                    $this->pdo = new PDO($dsn, $this->user, $this->password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]);
                    SimpleLogger::getInstance()->info('Conexión a base de datos establecida con éxito', [
                        'clase' => static::class,
                        'host' => $hostAttempt
                    ]);
                    return $this->pdo;
                } catch (PDOException $ex) {
                    $lastException = $ex;
                }
            }

            SimpleLogger::getInstance()->error('Error al conectar con la base de datos MariaDB', [
                'error' => $lastException ? $lastException->getMessage() : 'Error desconocido',
                'clase' => static::class
            ]);
            throw new Exception('No se pudo conectar a la base de datos "recetas_curiosas": ' . ($lastException ? $lastException->getMessage() : 'Error desconocido'));
        }
        return $this->pdo;
    }

    public function query(string $sql, array $params = []): array
    {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al ejecutar query SELECT', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function execute(string $sql, array $params = []): int
    {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al ejecutar sentencia SQL', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function lastInsertId(): int
    {
        return (int)$this->connect()->lastInsertId();
    }

    public function close(): void
    {
        $this->pdo = null;
        SimpleLogger::getInstance()->info('Conexión a base de datos cerrada correctamente');
    }
}
?>
