<?php
/**
 * Modelo/Productos.php
 * Clase Producto: propiedades, validación y métodos guardar(), editar(), buscar(), listar(), eliminar().
 */
require_once __DIR__ . '/conexion.php';

class Producto
{
    public $id;
    public $codigo;
    public $producto;
    public $precio;
    public $cantidad;

    private $db;
    private $tabla = 'productos';

    public function __construct($datos = [])
    {
        $this->db       = DB::getInstancia();
        $this->id       = isset($datos['id']) ? trim((string)$datos['id']) : null;
        $this->codigo   = isset($datos['codigo']) ? trim((string)$datos['codigo']) : '';
        $this->producto = isset($datos['producto']) ? trim((string)$datos['producto']) : '';
        $this->precio   = isset($datos['precio']) ? trim((string)$datos['precio']) : '';
        $this->cantidad = isset($datos['cantidad']) ? trim((string)$datos['cantidad']) : '';
    }

    /**
     * Valida los campos obligatorios.
     * $esNuevo = true  -> cantidad mínima 1 (regla de negocio para registrar)
     * $esNuevo = false -> cantidad mínima 0 (al modificar puede estar agotado)
     * Devuelve un arreglo asociativo campo => mensaje (vacío si todo está bien).
     */
    public function validar($esNuevo = true)
    {
        $errores = [];

        if ($this->codigo === '') {
            $errores['codigo'] = 'El código es obligatorio.';
        } elseif (mb_strlen($this->codigo) > 20) {
            $errores['codigo'] = 'El código no puede pasar de 20 caracteres.';
        }

        if ($this->producto === '') {
            $errores['producto'] = 'El nombre del producto es obligatorio.';
        } elseif (mb_strlen($this->producto) > 100) {
            $errores['producto'] = 'El producto no puede pasar de 100 caracteres.';
        }

        if ($this->precio === '' || !is_numeric($this->precio) || (float)$this->precio <= 0) {
            $errores['precio'] = 'El precio debe ser un número mayor que 0.';
        }

        $minimo = $esNuevo ? 1 : 0;
        if ($this->cantidad === '' || filter_var($this->cantidad, FILTER_VALIDATE_INT) === false || (int)$this->cantidad < $minimo) {
            $errores['cantidad'] = "La cantidad debe ser un entero mayor o igual a $minimo.";
        }

        if (!$esNuevo && (empty($this->id) || filter_var($this->id, FILTER_VALIDATE_INT) === false)) {
            $errores['id'] = 'Debe seleccionar un producto válido para modificar.';
        }

        // Código único (al modificar se excluye el propio registro)
        if (!isset($errores['codigo'])) {
            $sql    = 'SELECT id FROM productos WHERE codigo = :codigo' . ($esNuevo ? '' : ' AND id <> :id');
            $params = ['codigo' => $this->codigo];
            if (!$esNuevo && !isset($errores['id'])) {
                $params['id'] = (int)$this->id;
            } elseif (!$esNuevo) {
                // id inválido: ya hay error en 'id', se evita consultar con un parámetro faltante
                return $errores;
            }
            if (count($this->db->query($sql, $params)) > 0) {
                $errores['codigo'] = 'Ya existe un producto con ese código.';
            }
        }

        return $errores;
    }

    /** Datos listos para la BD (tipos correctos) */
    private function datos()
    {
        return [
            'codigo'   => $this->codigo,
            'producto' => $this->producto,
            'precio'   => (float)$this->precio,
            'cantidad' => (int)$this->cantidad,
        ];
    }

    /** INSERT. Devuelve el id nuevo. */
    public function guardar()
    {
        return $this->db->insertSeguro($this->tabla, $this->datos());
    }

    /** UPDATE. Lanza excepción si el id no existe. */
    public function editar()
    {
        $filas = $this->db->updateSeguro($this->tabla, $this->datos(), (int)$this->id);
        if ($filas === 0) {
            throw new Exception('El producto que intenta modificar no existe.');
        }
        return $filas;
    }

    /** DELETE. Devuelve las filas eliminadas. */
    public function eliminar($id)
    {
        return $this->db->deleteSeguro($this->tabla, (int)$id);
    }

    /** Busca por código o nombre (texto parcial) */
    public function buscar($texto = '')
    {
        $texto = trim((string)$texto);
        if ($texto === '') {
            return $this->listar();
        }
        return $this->db->query(
            'SELECT * FROM productos WHERE codigo LIKE :t1 OR producto LIKE :t2 ORDER BY id DESC',
            ['t1' => "%$texto%", 't2' => "%$texto%"]
        );
    }

    public function listar()
    {
        return $this->db->query('SELECT * FROM productos ORDER BY id DESC');
    }
}
?>