# CRUD de Productos — Fetch API, PHP y MySQL

<div align="center">

  # CRUD-API-Fetch-y-MySQL

  **Aplicación web para la gestión de productos mediante operaciones CRUD.**

  <p>
    <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
    <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
    <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
    <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  </p>

  <p>
    <img src="https://img.shields.io/badge/Bootstrap-7952B3?style=flat-square&logo=bootstrap&logoColor=white" alt="Bootstrap">
    <img src="https://img.shields.io/badge/Fetch_API-00599C?style=flat-square&logo=javascript&logoColor=white" alt="Fetch API">
    <img src="https://img.shields.io/badge/PDO-PHP-777BB4?style=flat-square&logo=php&logoColor=white" alt="PDO">
    <img src="https://img.shields.io/badge/SweetAlert2-7066E0?style=flat-square&logo=sweetalert2&logoColor=white" alt="SweetAlert2">
  </p>

  <p>
    <img src="https://img.shields.io/badge/Status-Completed-success?style=flat-square" alt="Status">
    <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square" alt="Database">
  </p>

</div>

---

## Descripción

Aplicación web para la gestión de productos mediante operaciones CRUD (*Create, Read, Update, Delete*).

El proyecto utiliza JavaScript Fetch API para establecer comunicación asíncrona con un backend desarrollado en PHP. Las operaciones sobre la base de datos MySQL se gestionan mediante PDO (*PHP Data Objects*), utilizando consultas parametrizadas para interactuar con los registros.

La interfaz permite administrar productos sin necesidad de recargar la página, procesando las respuestas del servidor en formato JSON.

## Características

- **Registrar productos:** agregar productos con código, nombre, precio y cantidad.
- **Consultar productos:** visualizar los registros almacenados en una tabla.
- **Buscar productos:** filtrar registros por código o nombre.
- **Modificar productos:** actualizar la información de productos existentes.
- **Eliminar productos:** eliminar registros mediante confirmación previa.
- **Validación de datos:** comprobaciones tanto en el cliente como en el servidor.
- **Comunicación asíncrona:** solicitudes HTTP mediante Fetch API y respuestas JSON.
- **Consultas parametrizadas:** interacción con MySQL mediante PDO y prepared statements.
- **Interfaz dinámica:** actualización de los registros sin recargar la página.

## Tecnologías utilizadas

| Tecnología | Aplicación |
|---|---|
| HTML5 | Estructura de la interfaz |
| CSS3 | Estilos y presentación |
| JavaScript | Lógica del cliente y manipulación del DOM |
| Fetch API | Comunicación asíncrona con el backend |
| PHP | Procesamiento de solicitudes y lógica del servidor |
| MySQL | Almacenamiento de información |
| PDO | Conexión y consultas a la base de datos |
| Bootstrap 5.3.3 | Diseño y componentes de interfaz |
| Bootstrap Icons | Iconografía |
| SweetAlert2 | Alertas y confirmaciones |

## Estructura del proyecto

```text
CRUD-API-Fetch-y-MySQL/
│
├── Modelo/
│   ├── conexion.php
│   └── Productos.php
│
├── bd.sql
├── index.html
├── registrar.php
├── script.js
└── README.md
```

### Descripción de archivos

| Archivo | Descripción |
|---|---|
| `index.html` | Interfaz principal, formulario de productos y tabla de registros. |
| `script.js` | Validaciones del cliente, gestión de eventos, solicitudes Fetch y actualización dinámica de la interfaz. |
| `registrar.php` | Controlador que recibe las solicitudes, identifica las operaciones y devuelve respuestas JSON. |
| `Modelo/Productos.php` | Clase encargada de las validaciones y operaciones CRUD. |
| `Modelo/conexion.php` | Gestiona la conexión a MySQL mediante PDO. |
| `bd.sql` | Script SQL para crear la base de datos, la tabla y registros de prueba. |

## Instalación y ejecución

### Requisitos

- Servidor web local (XAMPP, WampServer o equivalente).
- PHP con la extensión PDO MySQL habilitada.
- MySQL o MariaDB.
- Navegador web moderno.

### 1. Clonar el repositorio

```bash
git clone https://github.com/Eloy-S/CRUD-API-Fetch-y-MySQL.git
```

Coloca la carpeta del proyecto dentro del directorio público de tu servidor web.

Por ejemplo, en WampServer:

```text
C:\wamp64\www\CRUD-API-Fetch-y-MySQL
```

### 2. Crear la base de datos

Abre phpMyAdmin o un cliente MySQL e importa el archivo:

```text
bd.sql
```

El script crea la base de datos `productosdb`, la tabla `productos` y algunos registros de prueba.

### 3. Configurar la conexión

Abre el archivo:

```text
Modelo/conexion.php
```

Verifica los parámetros de conexión:

```php
private $host    = 'localhost';
private $bd      = 'productosdb';
private $usuario = 'root';
private $clave   = '';
```

Modifica el usuario, la contraseña y el host según la configuración de tu entorno local.

### 4. Ejecutar el proyecto

Inicia los servicios Apache y MySQL desde XAMPP o WampServer.

Abre el navegador y accede a:

```text
http://localhost/CRUD-API-Fetch-y-MySQL/
```

## Funcionamiento

La aplicación utiliza Fetch API para enviar solicitudes asíncronas al archivo `registrar.php`.

El controlador identifica la operación solicitada y delega su ejecución a la clase `Producto`, encargada de gestionar las operaciones correspondientes sobre la base de datos.

Las acciones disponibles son:

| Acción | Operación |
|---|---|
| `Guardar` | Registra un producto. |
| `Listar` | Obtiene todos los productos. |
| `Buscar` | Busca productos por código o nombre. |
| `Modificar` | Actualiza la información de un producto. |
| `Eliminar` | Elimina un producto. |

El backend devuelve respuestas en formato JSON, que JavaScript procesa para actualizar dinámicamente la interfaz sin necesidad de recargar la página.

## Base de datos

La aplicación utiliza una base de datos denominada `productosdb`, que contiene una tabla llamada `productos`.

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | INT | Identificador autoincremental. |
| `codigo` | VARCHAR(20) | Código del producto. |
| `producto` | VARCHAR(100) | Nombre del producto. |
| `precio` | DECIMAL(10,2) | Precio del producto. |
| `cantidad` | INT | Existencias disponibles. |

## Objetivo del proyecto

Aplicar conceptos de desarrollo web frontend y backend mediante la integración de JavaScript, PHP y MySQL.

El proyecto permite comprender la comunicación asíncrona entre cliente y servidor, la separación de responsabilidades mediante programación orientada a objetos y el acceso a bases de datos utilizando consultas parametrizadas.

## Autor

**Eloy Samaniego**

## Repositorio

[CRUD-API-Fetch-y-MySQL](https://github.com/Eloy-S/CRUD-API-Fetch-y-MySQL)

---

<div align="center">

  **Desarrollado como proyecto de aprendizaje de desarrollo web.**

</div>