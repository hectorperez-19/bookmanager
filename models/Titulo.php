<?php
/**
 * Modelo Titulo (libro): CRUD de la tabla "titulos" (base de datos dblibreria).
 * Columnas: id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas,
 *           notas, fecha_pub, contrato.
 * Incluye getPublicadores() para llenar el <select> de editoriales.
 */
declare(strict_types=1);

require_once __DIR__ . '/Modelo.php';

class Titulo extends Modelo
{
    /** Tipos (categorías) de libro válidos. */
    public const TIPOS = [
        'business'     => 'Negocios (business)',
        'mod_cook'     => 'Cocina moderna (mod_cook)',
        'trad_cook'    => 'Cocina tradicional (trad_cook)',
        'popular_comp' => 'Informática popular (popular_comp)',
        'psychology'   => 'Psicología (psychology)',
        'UNDECIDED'    => 'Sin definir (UNDECIDED)',
    ];

    private string  $id_titulo    = '';
    private string  $titulo       = '';
    private string  $tipo         = 'UNDECIDED';
    private string  $id_pub       = '';
    private ?float  $precio       = null;
    private ?float  $avance       = null;
    private ?int    $total_ventas = null;
    private string  $notas        = '';
    private string  $fecha_pub    = '';
    private string  $contrato     = '0';

    // ---------------------------------------------------------
    // Lectura
    // ---------------------------------------------------------

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas,
                    t.fecha_pub, t.contrato, p.nombre_pub
             FROM titulos AS t
             LEFT JOIN publicadores AS p ON p.id_pub = t.id_pub
             ORDER BY t.titulo'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, t.avance,
                    t.total_ventas, t.notas, t.fecha_pub, t.contrato, p.nombre_pub
             FROM titulos AS t
             LEFT JOIN publicadores AS p ON p.id_pub = t.id_pub
             WHERE t.id_titulo = :id'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /** Editoriales para el <select> del formulario. */
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function contarPublicadores(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function precioPromedio(): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(AVG(precio), 0) FROM titulos');
        $stmt->execute();

        return (float) $stmt->fetchColumn();
    }

    /** Los títulos más vendidos (para el panel de inicio). */
    public function masVendidos(int $limite = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.titulo, t.total_ventas, p.nombre_pub
             FROM titulos AS t
             LEFT JOIN publicadores AS p ON p.id_pub = t.id_pub
             WHERE t.total_ventas IS NOT NULL
             ORDER BY t.total_ventas DESC
             LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Registros de otras tablas que dependen del título (ventas, autores, derechos). */
    public function contarRelacionados(string $id): int
    {
        $stmt = $this->db->prepare(
            'SELECT (SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = :id1)
                  + (SELECT COUNT(*) FROM titulo_autor  WHERE id_titulo = :id2)
                  + (SELECT COUNT(*) FROM derechos      WHERE id_titulo = :id3)'
        );
        $stmt->execute([':id1' => $id, ':id2' => $id, ':id3' => $id]);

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
                'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance,
                                      total_ventas, notas, fecha_pub, contrato)
                 VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance,
                         :total_ventas, :notas, :fecha_pub, :contrato)'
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
        $datos['id_titulo'] = $id; // el código no se cambia al editar

        if (!$this->validar($datos, false)) {
            return false;
        }

        try {
            $stmt = $this->db->prepare(
                'UPDATE titulos
                 SET titulo       = :titulo,
                     tipo         = :tipo,
                     id_pub       = :id_pub,
                     precio       = :precio,
                     avance       = :avance,
                     total_ventas = :total_ventas,
                     notas        = :notas,
                     fecha_pub    = :fecha_pub,
                     contrato     = :contrato
                 WHERE id_titulo = :id_titulo'
            );
            $stmt->execute($this->parametros());
            return true;
        } catch (PDOException $e) {
            $this->manejarErrorBD($e);
            return false;
        }
    }

    /**
     * Elimina el título solo si no tiene ventas, autores ni derechos asociados
     * (las tablas son MyISAM y no tienen llaves foráneas que lo impidan).
     */
    public function delete(string $id): bool
    {
        $this->limpiarErrores();

        if ($this->contarRelacionados($id) > 0) {
            $this->agregarError('general', 'No se puede eliminar: el título tiene ventas, autores o derechos registrados.');
            return false;
        }

        try {
            $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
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

        $this->id_titulo = strtoupper($this->texto($datos, 'id_titulo') ?? '');
        $this->titulo    = $this->texto($datos, 'titulo') ?? '';
        $this->tipo      = $this->texto($datos, 'tipo') ?? 'UNDECIDED';
        $this->id_pub    = $this->texto($datos, 'id_pub') ?? '';
        $this->notas     = $this->texto($datos, 'notas') ?? '';
        $this->contrato  = !empty($datos['contrato']) ? '1' : '0';
        $fecha           = $this->texto($datos, 'fecha_pub') ?? '';

        // Código: 2 letras + 4 dígitos (ej. BU1032)
        if (!preg_match('/^[A-Z]{2}\d{4}$/', $this->id_titulo)) {
            $this->agregarError('id_titulo', 'El código debe tener 2 letras y 4 dígitos (ej. BU1234).');
        } elseif ($esNuevo && $this->existe($this->id_titulo)) {
            $this->agregarError('id_titulo', 'Ya existe un título con ese código.');
        }

        if ($this->titulo === '') {
            $this->agregarError('titulo', 'El título no puede estar vacío.');
        } elseif (mb_strlen($this->titulo) > 60) {
            $this->agregarError('titulo', 'El título no puede pasar de 60 caracteres.');
        }

        if (!array_key_exists($this->tipo, self::TIPOS)) {
            $this->agregarError('tipo', 'Selecciona un tipo de libro válido.');
        }

        if ($this->id_pub === '') {
            $this->agregarError('id_pub', 'Selecciona una editorial.');
        } elseif (!$this->publicadorExiste($this->id_pub)) {
            $this->agregarError('id_pub', 'La editorial seleccionada no existe.');
        }

        $this->precio = $this->decimalNoNegativo($datos, 'precio', 'El precio');
        $this->avance = $this->decimalNoNegativo($datos, 'avance', 'El avance');
        $this->total_ventas = $this->enteroNoNegativo($datos, 'total_ventas', 'Las ventas');

        if (mb_strlen($this->notas) > 255) {
            $this->agregarError('notas', 'Las notas no pueden pasar de 255 caracteres.');
        }

        // fecha_pub es DATETIME: se recibe la fecha del formulario y se guarda a las 12:00
        $f = DateTime::createFromFormat('!Y-m-d', $fecha);
        if (!$f || $f->format('Y-m-d') !== $fecha) {
            $this->agregarError('fecha_pub', 'Indica una fecha de publicación válida.');
            $this->fecha_pub = '';
        } else {
            $this->fecha_pub = $fecha . ' 12:00:00';
        }

        return !$this->tieneErrores();
    }

    private function publicadorExiste(string $idPub): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $idPub]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /** Valida un monto opcional: numérico y no negativo. */
    private function decimalNoNegativo(array $datos, string $campo, string $etiqueta): ?float
    {
        $valor = $this->texto($datos, $campo);
        if ($valor === null) {
            return null;
        }

        if (!is_numeric($valor)) {
            $this->agregarError($campo, "$etiqueta debe ser un número.");
            return null;
        }

        if ((float) $valor < 0) {
            $this->agregarError($campo, "$etiqueta no puede ser negativo.");
            return null;
        }

        if ((float) $valor > 99999999) {
            $this->agregarError($campo, "$etiqueta es demasiado alto.");
            return null;
        }

        return round((float) $valor, 2);
    }

    /** Valida un entero opcional no negativo. */
    private function enteroNoNegativo(array $datos, string $campo, string $etiqueta): ?int
    {
        $valor = $this->texto($datos, $campo);
        if ($valor === null) {
            return null;
        }

        if (filter_var($valor, FILTER_VALIDATE_INT) === false) {
            $this->agregarError($campo, "$etiqueta deben ser un número entero.");
            return null;
        }

        if ((int) $valor < 0 || (int) $valor > 2147483647) {
            $this->agregarError($campo, "$etiqueta no pueden ser negativas.");
            return null;
        }

        return (int) $valor;
    }

    private function parametros(): array
    {
        return [
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
        ];
    }
}
