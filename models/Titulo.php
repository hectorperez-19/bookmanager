<?php
/**
 * Modelo Titulo (libro): CRUD de la tabla "titulos".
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

    private string  $id_titulo         = '';
    private string  $titulo            = '';
    private string  $tipo              = 'UNDECIDED';
    private ?string $id_pub            = null;
    private ?string $precio            = null;
    private ?string $avance            = null;
    private ?int    $regalias          = null;
    private ?int    $ventas_anuales    = null;
    private ?string $notas             = null;
    private string  $fecha_publicacion = '';

    // ---------------------------------------------------------
    // Lectura
    // ---------------------------------------------------------

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.ventas_anuales,
                    t.fecha_publicacion, p.nombre_pub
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
            'SELECT t.*, p.nombre_pub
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

    /** Los títulos más vendidos (para el dashboard). */
    public function masVendidos(int $limite = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.titulo, t.ventas_anuales, p.nombre_pub
             FROM titulos AS t
             LEFT JOIN publicadores AS p ON p.id_pub = t.id_pub
             WHERE t.ventas_anuales IS NOT NULL
             ORDER BY t.ventas_anuales DESC
             LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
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
                                      regalias, ventas_anuales, notas, fecha_publicacion)
                 VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance,
                         :regalias, :ventas_anuales, :notas, :fecha_publicacion)'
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
                 SET titulo            = :titulo,
                     tipo              = :tipo,
                     id_pub            = :id_pub,
                     precio            = :precio,
                     avance            = :avance,
                     regalias          = :regalias,
                     ventas_anuales    = :ventas_anuales,
                     notas             = :notas,
                     fecha_publicacion = :fecha_publicacion
                 WHERE id_titulo = :id_titulo'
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

        $this->id_titulo         = strtoupper($this->texto($datos, 'id_titulo') ?? '');
        $this->titulo            = $this->texto($datos, 'titulo') ?? '';
        $this->tipo              = $this->texto($datos, 'tipo') ?? 'UNDECIDED';
        $this->id_pub            = $this->texto($datos, 'id_pub');
        $this->notas             = $this->texto($datos, 'notas');
        $this->fecha_publicacion = $this->texto($datos, 'fecha_publicacion') ?? '';

        // Código: 2 letras + 4 dígitos (ej. BU1032)
        if (!preg_match('/^[A-Z]{2}\d{4}$/', $this->id_titulo)) {
            $this->agregarError('id_titulo', 'El código debe tener 2 letras y 4 dígitos (ej. BU1234).');
        } elseif ($esNuevo && $this->existe($this->id_titulo)) {
            $this->agregarError('id_titulo', 'Ya existe un título con ese código.');
        }

        if ($this->titulo === '') {
            $this->agregarError('titulo', 'El título no puede estar vacío.');
        } elseif (mb_strlen($this->titulo) > 80) {
            $this->agregarError('titulo', 'El título no puede pasar de 80 caracteres.');
        }

        if (!array_key_exists($this->tipo, self::TIPOS)) {
            $this->agregarError('tipo', 'Selecciona un tipo de libro válido.');
        }

        if ($this->id_pub === null) {
            $this->agregarError('id_pub', 'Selecciona una editorial.');
        } elseif (!$this->publicadorExiste($this->id_pub)) {
            $this->agregarError('id_pub', 'La editorial seleccionada no existe.');
        }

        $this->precio = $this->decimalNoNegativo($datos, 'precio', 'El precio');
        $this->avance = $this->decimalNoNegativo($datos, 'avance', 'El avance');

        $this->regalias = $this->enteroEnRango($datos, 'regalias', 'Las regalías', 0, 100);
        $this->ventas_anuales = $this->enteroEnRango($datos, 'ventas_anuales', 'Las ventas', 0, 99999999);

        if ($this->notas !== null && mb_strlen($this->notas) > 200) {
            $this->agregarError('notas', 'Las notas no pueden pasar de 200 caracteres.');
        }

        $fecha = DateTime::createFromFormat('!Y-m-d', $this->fecha_publicacion);
        if (!$fecha || $fecha->format('Y-m-d') !== $this->fecha_publicacion) {
            $this->agregarError('fecha_publicacion', 'Indica una fecha de publicación válida.');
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
    private function decimalNoNegativo(array $datos, string $campo, string $etiqueta): ?string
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

        if ((float) $valor > 99999999.99) {
            $this->agregarError($campo, "$etiqueta es demasiado alto.");
            return null;
        }

        return number_format((float) $valor, 2, '.', '');
    }

    /** Valida un entero opcional dentro de un rango. */
    private function enteroEnRango(array $datos, string $campo, string $etiqueta, int $min, int $max): ?int
    {
        $valor = $this->texto($datos, $campo);
        if ($valor === null) {
            return null;
        }

        if (filter_var($valor, FILTER_VALIDATE_INT) === false) {
            $this->agregarError($campo, "$etiqueta deben ser un número entero.");
            return null;
        }

        $entero = (int) $valor;
        if ($entero < $min || $entero > $max) {
            $this->agregarError($campo, "$etiqueta deben estar entre $min y $max.");
            return null;
        }

        return $entero;
    }

    private function parametros(): array
    {
        return [
            ':id_titulo'         => $this->id_titulo,
            ':titulo'            => $this->titulo,
            ':tipo'              => $this->tipo,
            ':id_pub'            => $this->id_pub,
            ':precio'            => $this->precio,
            ':avance'            => $this->avance,
            ':regalias'          => $this->regalias,
            ':ventas_anuales'    => $this->ventas_anuales,
            ':notas'             => $this->notas,
            ':fecha_publicacion' => $this->fecha_publicacion,
        ];
    }
}
