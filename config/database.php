<?php
/**
 * Clase Database
 * Crea y entrega una única conexión PDO a MySQL.
 *
 * Las credenciales se leen de config/credenciales.php (no se sube a Git).
 * Copia config/credenciales.example.php como credenciales.php y ajústalo:
 *   - En local (Laragon/XAMPP): host localhost, usuario root, sin contraseña.
 *   - En InfinityFree: los datos de "MySQL Databases" del panel.
 */
declare(strict_types=1);

class Database
{
    private string $host;
    private string $dbname;
    private string $user;
    private string $pass;
    private string $charset = 'utf8mb4';

    private static ?PDO $conexion = null;

    public function __construct()
    {
        $archivo = __DIR__ . '/credenciales.php';
        $config  = is_file($archivo) ? require $archivo : [];

        $this->host   = $config['host']   ?? 'localhost';
        $this->dbname = $config['dbname'] ?? 'dblibreria';
        $this->user   = $config['user']   ?? 'root';
        $this->pass   = $config['pass']   ?? '';
    }

    /**
     * Devuelve la instancia de PDO (la crea la primera vez).
     */
    public function getConnection(): PDO
    {
        if (self::$conexion === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

            self::$conexion = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return self::$conexion;
    }
}
