<?php
/**
 * Modelo Tienda: CRUD de la tabla "tiendas" (base de datos dblibreria).
 * Columnas: id_tienda, nombre_tienda, direcc_tienda, ciudad, estado,
 *           pais, cod_postal, terminos.
 * Todas las consultas usan sentencias preparadas.
 */
declare(strict_types=1);

require_once __DIR__ . '/Modelo.php';

class Tienda extends Modelo
{
    /** Condiciones de pago permitidas (columna "terminos"). */
    public const TERMINOS = ['Net 30', 'Net 60', 'Net 90'];

    private string $id_tienda     = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad        = '';
    private string $estado        = '';
    private string $pais          = 'USA';
    private string $cod_postal    = '';
    private string $terminos      = 'Net 30';

    // ---------------------------------------------------------
    // Lectura
    // ---------------------------------------------------------

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
             FROM tiendas
             ORDER BY nombre_tienda'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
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

    /** Tiendas con el total de unidades vendidas (tabla detalle_venta), para el panel. */
    public function conUnidadesVendidas(int $limite = 7): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_tienda, t.nombre_tienda, t.ciudad, t.estado,
                    COALESCE(SUM(d.cantidad), 0) AS unidades
             FROM tiendas AS t
             LEFT JOIN detalle_venta AS d ON d.id_tienda = t.id_tienda
             GROUP BY t.id_tienda, t.nombre_tienda, t.ciudad, t.estado
             ORDER BY unidades DESC, t.nombre_tienda
             LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Cantidad de ventas registradas para una tienda (tablas ventas y detalle_venta). */
    public function contarVentas(string $id): int
    {
        $stmt = $this->db->prepare(
            'SELECT (SELECT COUNT(*) FROM ventas WHERE id_tienda = :id1)
                  + (SELECT COUNT(*) FROM detalle_venta WHERE id_tienda = :id2)'
        );
        $stmt->execute([':id1' => $id, ':id2' => $id]);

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
                'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                 VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)'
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
                     direcc_tienda = :direcc_tienda,
                     ciudad        = :ciudad,
                     estado        = :estado,
                     pais          = :pais,
                     cod_postal    = :cod_postal,
                     terminos      = :terminos
                 WHERE id_tienda = :id_tienda'
            );
            $stmt->execute($this->parametros());
            return true;
        } catch (PDOException $e) {
            $this->manejarErrorBD($e);
            return false;
        }
    }

    /**
     * Elimina la tienda solo si no tiene ventas registradas,
     * para no dejar ventas huérfanas (las tablas son MyISAM y no tienen llaves foráneas).
     */
    public function delete(string $id): bool
    {
        $this->limpiarErrores();

        if ($this->contarVentas($id) > 0) {
            $this->agregarError('general', 'No se puede eliminar: la tienda tiene ventas registradas.');
            return false;
        }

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
        $this->direcc_tienda = $this->texto($datos, 'direcc_tienda') ?? '';
        $this->ciudad        = $this->texto($datos, 'ciudad') ?? '';
        $this->estado        = strtoupper($this->texto($datos, 'estado') ?? '');
        $this->pais          = strtoupper($this->texto($datos, 'pais') ?? 'USA');
        $this->cod_postal    = $this->texto($datos, 'cod_postal') ?? '';
        $this->terminos      = $this->texto($datos, 'terminos') ?? '';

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

        if (mb_strlen($this->direcc_tienda) > 40) {
            $this->agregarError('direcc_tienda', 'La dirección no puede pasar de 40 caracteres.');
        }

        if (mb_strlen($this->ciudad) > 15) {
            $this->agregarError('ciudad', 'La ciudad no puede pasar de 15 caracteres.');
        }

        if ($this->estado !== '' && !preg_match('/^[A-Z]{2}$/', $this->estado)) {
            $this->agregarError('estado', 'El estado debe ser de 2 letras (ej. WA, CA).');
        }

        if (!preg_match('/^[A-Z]{2,3}$/', $this->pais)) {
            $this->agregarError('pais', 'El país debe ser un código de 2 o 3 letras (ej. USA, DO).');
        }

        if ($this->cod_postal !== '' && !preg_match('/^\d{5}$/', $this->cod_postal)) {
            $this->agregarError('cod_postal', 'El código postal debe tener 5 dígitos.');
        }

        if (!in_array($this->terminos, self::TERMINOS, true)) {
            $this->agregarError('terminos', 'Selecciona una condición de pago válida.');
        }

        return !$this->tieneErrores();
    }

    private function parametros(): array
    {
        return [
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ];
    }
}
