<<<<<<< HEAD
### CRUD-API-Fetch-y-MySQL
=======
# CRUD de Productos — Fetch API, PHP y MySQL

Aplicación web para la gestión de productos mediante operaciones CRUD (Create, Read, Update, Delete). El proyecto utiliza JavaScript `Fetch API` para la comunicación asíncrona con un backend desarrollado en PHP, que gestiona las operaciones sobre una base de datos MySQL mediante PDO.

## Características

- **Registrar productos:** agregar productos con código, nombre, precio y cantidad.
- **Consultar productos:** visualizar los registros almacenados en una tabla.
- **Buscar productos:** filtrar por código o nombre.
- **Modificar productos:** actualizar la información de registros existentes.
- **Eliminar productos:** eliminar registros con confirmación previa.
- **Validación de datos:** comprobaciones en el cliente y en el servidor.
- **Comunicación asíncrona:** solicitudes HTTP mediante Fetch API y respuestas en formato JSON.
- **Consultas parametrizadas:** acceso a MySQL mediante PDO y prepared statements.

## Tecnologías utilizadas

| Tecnología | Uso |
|---|---|
| HTML5 | Estructura de la interfaz |
| CSS3 | Estilos de presentación |
| JavaScript | Lógica del cliente y manipulación del DOM |
| Fetch API | Comunicación asíncrona con el servidor |
| PHP | Procesamiento de solicitudes y lógica del backend |
| MySQL | Almacenamiento de información |
| PDO | Conexión y consultas a la base de datos |
| Bootstrap 5.3.3 | Diseño de la interfaz |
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

- `index.html`: interfaz principal, formulario de productos y tabla de registros.
- `script.js`: validaciones del cliente, eventos, solicitudes Fetch y actualización dinámica de la interfaz.
- `registrar.php`: controlador que recibe las solicitudes, ejecuta la acción correspondiente y devuelve respuestas JSON.
- `Modelo/Productos.php`: clase encargada de la validación y las operaciones CRUD.
- `Modelo/conexion.php`: administra la conexión a MySQL mediante PDO.
- `bd.sql`: script SQL para crear la base de datos, la tabla y registros de prueba.

## Instalación y ejecución

### Requisitos

- Servidor web local, como WampServer o XAMPP.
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

Abre:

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

Ajusta el usuario, la contraseña y el host según la configuración de tu entorno local.

### 4. Ejecutar el proyecto

Inicia los servicios Apache y MySQL desde WampServer o XAMPP.

Abre el navegador y accede a:

```text
http://localhost/CRUD-API-Fetch-y-MySQL/
```

## Funcionamiento

La aplicación utiliza `Fetch API` para enviar solicitudes asíncronas al archivo `registrar.php`. El controlador identifica la operación solicitada y delega su ejecución a la clase `Producto`.

Las acciones disponibles son:

| Acción | Operación |
|---|---|
| `Guardar` | Registra un producto |
| `Listar` | Obtiene todos los productos |
| `Buscar` | Busca por código o nombre |
| `Modificar` | Actualiza un producto |
| `Eliminar` | Elimina un producto |

El backend devuelve respuestas en formato JSON, que JavaScript procesa para actualizar la interfaz sin necesidad de recargar la página.

## Base de datos

La aplicación utiliza una base de datos llamada `productosdb`, que contiene la tabla `productos`.

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | INT | Identificador autoincremental |
| `codigo` | VARCHAR(20) | Código del producto |
| `producto` | VARCHAR(100) | Nombre del producto |
| `precio` | DECIMAL(10,2) | Precio |
| `cantidad` | INT | Existencias disponibles |

## Objetivo del proyecto

Aplicar conceptos de desarrollo web frontend y backend mediante la integración de JavaScript, PHP y MySQL. El proyecto permite comprender la comunicación asíncrona entre cliente y servidor, la separación de responsabilidades mediante programación orientada a objetos y el acceso a bases de datos utilizando consultas parametrizadas.

---

**Autor:** Eloy Samaniego

**Repositorio:** [CRUD-API-Fetch-y-MySQL](https://github.com/Eloy-S/CRUD-API-Fetch-y-MySQL)
>>>>>>> d3d7985 (Update)
