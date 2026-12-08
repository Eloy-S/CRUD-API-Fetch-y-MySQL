<?php
/**
 * Modelo/conexion.php
 * Clase DB (Singleton) sobre PDO.
 * Expone: getInstancia(), query(), insertSeguro(), updateSeguro(), deleteSeguro().
 *
 * Seguridad:
 *  - Los VALORES siempre van con placeholders (sentencias preparadas) -> evita inyección SQL.
 *  - Los NOMBRES de tabla/columna no se pueden enlazar, por eso se validan con una
 *    expresión regular antes de armar el SQL.
 */
class DB
{
    // Ajuste estos datos según su servidor local (WAMP/XAMPP traen root sin clave)
    private const HOST    = 'localhost';
    private const NOMBRE  = 'productosdb';
    private const USUARIO = 'root';
    private const CLAVE   = '';

    /** @var DB|null única instancia (patrón Singleton) */
    private static $instancia = null;

    /** @var PDO */
    private $pdo;

    /** Constructor privado: nadie puede hacer new DB() desde fuera */
    private function __construct()
    {
        $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::NOMBRE . ';charset=utf8mb4';

        $this->pdo = new PDO($dsn, self::USUARIO, self::CLAVE, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errores -> PDOException
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas con nombre de columna
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepares reales del servidor
            PDO::MYSQL_ATTR_FOUND_ROWS   => true,                   // rowCount = filas encontradas, aunque no cambien
        ]);
    }

    /** Devuelve siempre la misma instancia */
    public static function getInstancia(): DB
    {
        if (self::$instancia === null) {
            self::$instancia = new DB();
        }
        return self::$instancia;
    }

    /** Evita el clonado del singleton */
    private function __clone() {}

    /**
     * Ejecuta un SELECT con parámetros nombrados y devuelve un array de filas.
     * Ej: query('SELECT * FROM productos WHERE codigo = :c', ['c' => 'P001'])
     */
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** INSERT seguro. Devuelve el id autogenerado. */
    public function insertSeguro(string $tabla, array $datos): int
    {
        $tabla    = $this->identificador($tabla);
        $columnas = [];
        $marcas   = [];
        $params   = [];

        foreach ($datos as $col => $valor) {
            $col        = $this->identificador($col);
            $columnas[] = "`$col`";
            $marcas[]   = ":v_$col";
            $params["v_$col"] = $valor;
        }

        $sql = "INSERT INTO `$tabla` (" . implode(', ', $columnas) . ') VALUES (' . implode(', ', $marcas) . ')';
        $this->pdo->prepare($sql)->execute($params);

        return (int)$this->pdo->lastInsertId();
    }

    /** UPDATE seguro por id. Devuelve las filas encontradas (0 = el id no existe). */
    public function updateSeguro(string $tabla, array $datos, int $id): int
    {
        $tabla  = $this->identificador($tabla);
        $sets   = [];
        $params = [];

        foreach ($datos as $col => $valor) {
            $col    = $this->identificador($col);
            $sets[] = "`$col` = :v_$col";
            $params["v_$col"] = $valor;
        }
        $params['p_id'] = $id;

        $sql  = "UPDATE `$tabla` SET " . implode(', ', $sets) . ' WHERE id = :p_id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->rowCount();
    }

    /** DELETE seguro por id. Devuelve las filas eliminadas. */
    public function deleteSeguro(string $tabla, int $id): int
    {
        $tabla = $this->identificador($tabla);
        $stmt  = $this->pdo->prepare("DELETE FROM `$tabla` WHERE id = :p_id");
        $stmt->execute(['p_id' => $id]);
        return $stmt->rowCount();
    }

    /** Valida nombres de tabla/columna (solo letras, números y guion bajo) */
    private function identificador(string $nombre): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $nombre)) {
            throw new InvalidArgumentException('Identificador SQL no válido.');
        }
        return $nombre;
    }
}
?>