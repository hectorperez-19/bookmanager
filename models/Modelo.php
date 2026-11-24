<?php
/**
 * Clase base abstracta para los modelos.
 * Encapsula la conexión PDO y el manejo de errores de validación,
 * para que Tienda y Titulo hereden ese comportamiento común.
 */
declare(strict_types=1);

abstract class Modelo
{
    protected PDO $db;

    /** @var array<string, string> errores de validación (campo => mensaje) */
    private array $errores = [];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Cada modelo valida sus propios datos. */
    abstract protected function validar(array $datos, bool $esNuevo): bool;

    public function getErrores(): array
    {
        return $this->errores;
    }

    protected function agregarError(string $campo, string $mensaje): void
    {
        $this->errores[$campo] = $mensaje;
    }

    protected function limpiarErrores(): void
    {
        $this->errores = [];
    }

    protected function tieneErrores(): bool
    {
        return $this->errores !== [];
    }

    /** Recorta espacios; devuelve null si queda vacío. */
    protected function texto(array $datos, string $campo): ?string
    {
        $valor = trim((string) ($datos[$campo] ?? ''));
        return $valor === '' ? null : $valor;
    }

    /** Traduce los errores de MySQL más comunes a mensajes entendibles. */
    protected function manejarErrorBD(PDOException $e): void
    {
        $codigo = $e->errorInfo[1] ?? 0;

        $mensaje = match ($codigo) {
            1062    => 'Ya existe un registro con ese código.',
            1451    => 'No se puede eliminar: hay otros registros relacionados (por ejemplo, ventas).',
            1452    => 'La editorial seleccionada no existe.',
            default => 'Ocurrió un error en la base de datos. Intenta de nuevo.',
        };

        $this->agregarError('general', $mensaje);
    }
}
