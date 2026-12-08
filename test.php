<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/Modelo/Productos.php';

try {
    $p = new Producto();
    $filas = $p->listar();
    echo 'listar() OK, filas: ' . count($filas);
} catch (Throwable $e) {
    echo get_class($e) . ': ' . $e->getMessage();
}