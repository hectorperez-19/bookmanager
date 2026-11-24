<?php
/**
 * Modelo Tienda: CRUD de la tabla "tiendas".
 * Todas las consultas usan sentencias preparadas.
 */
declare(strict_types=1);

require_once __DIR__ . '/Modelo.php';

class Tienda extends Modelo
{
    private string  $id_tienda     = '';
    private string  $nombre_tienda = '';
    private ?string $direccion     = null;
    private ?string $ciudad        = null;
    private ?string $estado        = null;
    private ?string $codigo_postal = null;

    // ---------------------------------------------------------
    // Lectura
    // ---------------------------------------------------------

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal
             FROM tiendas
             ORDER BY nombre_tienda'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal
             FROM tiendas
             WHERE id_tienda = :id'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    // ---------------------------------------------------------
    // Escritura
    // ---------------------------------------------------------

    public function create(array $datos): bool
    {
        if (!$this->validar($datos, true)) {
            return false;
        }

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO tiendas (id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal)
                 VALUES (:id_tienda, :nombre_tienda, :direccion, :ciudad, :estado, :codigo_postal)'
            );
            $stmt->execute($this->parametros());
            return true;
        } catch (PDOException $e) {
            $this->manejarErrorBD($e);
            return false;
        }
    }

    public function update(string $id, array $datos): bool
    {
        $datos['id_tienda'] = $id; // el código no se cambia al editar

        if (!$this->validar($datos, false)) {
            return false;
        }

        try {
            $stmt = $this->db->prepare(
                'UPDATE tiendas
                 SET nombre_tienda = :nombre_tienda,
                     direccion     = :direccion,
                     ciudad        = :ciudad,
                     estado        = :estado,
                     codigo_postal = :codigo_postal
                 WHERE id_tienda = :id_tienda'
            );
            $stmt->execute($this->parametros());
            return true;
        } catch (PDOException $e) {
            $this->manejarErrorBD($e);
            return false;
        }
    }

    public function delete(string $id): bool
    {
        $this->limpiarErrores();

        try {
            $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
            $stmt->execute([':id' => $id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            $this->manejarErrorBD($e);
            return false;
        }
    }

    // ---------------------------------------------------------
    // Validación (lógica de negocio)
    // ---------------------------------------------------------

    protected function validar(array $datos, bool $esNuevo): bool
    {
        $this->limpiarErrores();

        $this->id_tienda     = strtoupper($this->texto($datos, 'id_tienda') ?? '');
        $this->nombre_tienda = $this->texto($datos, 'nombre_tienda') ?? '';
        $this->direccion     = $this->texto($datos, 'direccion');
        $this->ciudad        = $this->texto($datos, 'ciudad');
        $estado              = $this->texto($datos, 'estado');
        $this->estado        = $estado === null ? null : strtoupper($estado);
        $this->codigo_postal = $this->texto($datos, 'codigo_postal');

        if (!preg_match('/^\d{4}$/', $this->id_tienda)) {
            $this->agregarError('id_tienda', 'El código debe tener exactamente 4 dígitos (ej. 8050).');
        } elseif ($esNuevo && $this->existe($this->id_tienda)) {
            $this->agregarError('id_tienda', 'Ya existe una tienda con ese código.');
        }

        if ($this->nombre_tienda === '') {
            $this->agregarError('nombre_tienda', 'El nombre de la tienda no puede estar vacío.');
        } elseif (mb_strlen($this->nombre_tienda) > 40) {
            $this->agregarError('nombre_tienda', 'El nombre no puede pasar de 40 caracteres.');
        }

        if ($this->direccion !== null && mb_strlen($this->direccion) > 40) {
            $this->agregarError('direccion', 'La dirección no puede pasar de 40 caracteres.');
        }

        if ($this->ciudad !== null && mb_strlen($this->ciudad) > 20) {
            $this->agregarError('ciudad', 'La ciudad no puede pasar de 20 caracteres.');
        }

        if ($this->estado !== null && !preg_match('/^[A-Z]{2}$/', $this->estado)) {
            $this->agregarError('estado', 'El estado debe ser de 2 letras (ej. WA, CA).');
        }

        if ($this->codigo_postal !== null && !preg_match('/^\d{5}$/', $this->codigo_postal)) {
            $this->agregarError('codigo_postal', 'El código postal debe tener 5 dígitos.');
        }

        return !$this->tieneErrores();
    }

    private function parametros(): array
    {
        return [
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direccion'     => $this->direccion,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':codigo_postal' => $this->codigo_postal,
        ];
    }
}
