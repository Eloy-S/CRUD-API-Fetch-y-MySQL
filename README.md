# Sistema de Autenticación con Doble Factor (2FA)

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-Compatible-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependencies-885630?style=for-the-badge&logo=composer&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-Markup-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Styles-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-Validation-0769AD?style=for-the-badge&logo=jquery&logoColor=white)
![TOTP](https://img.shields.io/badge/TOTP-RFC_6238-00897B?style=for-the-badge)
![2FA](https://img.shields.io/badge/Authentication-2FA-2E7D32?style=for-the-badge)
![Bcrypt](https://img.shields.io/badge/Password_Hashing-Bcrypt-555555?style=for-the-badge)
![PDO](https://img.shields.io/badge/Database-PDO-4169E1?style=for-the-badge)
![Git](https://img.shields.io/badge/Git-Version_Control-F05032?style=for-the-badge&logo=git&logoColor=white)
![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=for-the-badge&logo=github&logoColor=white)


### PHP · MySQL · TOTP · Google Authenticator

Sistema de registro y autenticación de usuarios desarrollado como proyecto académico para la asignatura **Desarrollo de Software VII / Ciberseguridad**, de la **Universidad Tecnológica de Panamá (UTP)**.

El proyecto implementa un mecanismo de autenticación multifactor (MFA) mediante **Time-Based One-Time Password (TOTP)**, permitiendo complementar la autenticación tradicional basada en usuario y contraseña con un segundo factor temporal de seis dígitos, compatible con aplicaciones como Google Authenticator.

El sistema incorpora principios de seguridad como el almacenamiento seguro de contraseñas, consultas preparadas, protección CSRF, validación de entradas, gestión de sesiones y control de privilegios en la base de datos.

---

## Características principales

### Autenticación y gestión de usuarios

- Registro de usuarios mediante formularios web.
    
- Validación de campos en frontend y backend.
    
- Comprobación de usuarios y correos electrónicos duplicados.
    
- Autenticación mediante usuario y contraseña.
    
- Verificación de contraseñas utilizando `password_verify()`.
    
- Gestión de sesiones para controlar el acceso a recursos protegidos.
    

### Autenticación de dos factores (2FA)

- Implementación del estándar TOTP (RFC 6238).
    
- Generación de secretos únicos por usuario.
    
- Codificación de secretos en Base32.
    
- Generación de códigos QR para vincular aplicaciones autenticadoras.
    
- Compatibilidad con Google Authenticator.
    
- Validación de códigos temporales de seis dígitos.
    
- Restricción del acceso al panel de control hasta completar la verificación del segundo factor.
    

### Seguridad de contraseñas

- Implementación de una interfaz POO (`HashInterface`) para abstraer las operaciones de hashing.
    
- Implementación de `PasswordHasher` utilizando `PASSWORD_BCRYPT`.
    
- Verificación de credenciales mediante `password_verify()`.
    
- Almacenamiento de hashes en lugar de contraseñas en texto plano.
    

### Protección de aplicaciones web

- Protección contra ataques CSRF mediante tokens criptográficamente seguros.
    
- Validación de tokens con `hash_equals()` para evitar comparaciones vulnerables a diferencias temporales.
    
- Sanitización y validación de entradas.
    
- Uso de consultas preparadas mediante PDO para reducir el riesgo de SQL Injection.
    
- Control de acceso basado en sesiones.
    
- Verificación explícita del estado de autenticación 2FA.
    

### Auditoría y control de acceso

- Registro de intentos de autenticación exitosos y fallidos.
    
- Almacenamiento de direcciones IP remotas.
    
- Registro de eventos en la tabla `intentos_login`.
    
- Usuario de base de datos dedicado con privilegios mínimos.
    
- Separación de permisos administrativos y permisos de la aplicación.
    

---

## Stack tecnológico

|Categoría|Tecnología|
|---|---|
|Backend|PHP 8+|
|Arquitectura|Programación Orientada a Objetos (POO)|
|Base de datos|MySQL / MariaDB|
|Acceso a datos|PDO|
|Autenticación|TOTP|
|Estándar 2FA|RFC 6238|
|Hashing de contraseñas|Bcrypt (`PASSWORD_BCRYPT`)|
|Dependencias|Composer|
|Librería TOTP|`sonata-project/google-authenticator`|
|Frontend|HTML5, CSS3 y JavaScript|
|Validación frontend|jQuery Validate|
|Servidor de desarrollo|WampServer|
|Aplicación autenticadora|Google Authenticator|

### Herramientas y tecnologías complementarias

- **Git:** Control de versiones.
    
- **GitHub:** Gestión y alojamiento del repositorio.
    
- **phpMyAdmin:** Administración de la base de datos.
    
- **Composer:** Gestión de dependencias PHP.
    

---

## Arquitectura del proyecto

El sistema utiliza una organización basada en responsabilidades, separando la lógica de autenticación, el acceso a datos, las utilidades de seguridad y las vistas de presentación.

```
EjemploLogin/
│
├── clases/
│   ├── HashInterface.php
│   ├── PasswordHasher.php
│   ├── RegistroUsuario.php
│   ├── SanitizarEntrada.php
│   ├── mysql.inc.php
│   └── objLoginAdmin.php
│
├── comunes/
│   ├── Bloque_seguridad.php
│   ├── footer.php
│   └── loginfunciones.php
│
├── Estilos/
│   ├── general.css
│   └── Techmania.css
│
├── formularios/
│   └── PanelControl.php
│
├── index.php
├── login.php
├── login_form.php
├── registro.php
├── verificar_2fa.php
│
├── vendor/
│   └── Dependencias administradas por Composer
│
├── composer.json
├── composer.lock
└── README.md
```

### Descripción de los componentes

|Componente|Responsabilidad|
|---|---|
|`HashInterface.php`|Define el contrato para las operaciones de hashing.|
|`PasswordHasher.php`|Implementa el hashing y la verificación de contraseñas.|
|`RegistroUsuario.php`|Gestiona el registro y la validación de usuarios.|
|`SanitizarEntrada.php`|Centraliza funciones de validación y saneamiento de entradas.|
|`mysql.inc.php`|Gestiona la conexión a MySQL mediante PDO.|
|`objLoginAdmin.php`|Gestiona la validación de credenciales y la auditoría de accesos.|
|`Bloque_seguridad.php`|Protege las rutas que requieren autenticación y 2FA.|
|`loginfunciones.php`|Contiene funciones auxiliares relacionadas con sesiones y autenticación.|
|`index.php`|Procesa las solicitudes de autenticación.|
|`registro.php`|Gestiona el registro de nuevos usuarios.|
|`verificar_2fa.php`|Gestiona la vinculación y validación del segundo factor.|
|`PanelControl.php`|Representa el panel de control protegido.|

---

## Flujo de autenticación

El proceso de autenticación se divide en cuatro etapas:

```
       ┌──────────────────────┐
       │  Registro de usuario │
       └──────────┬───────────┘
                  │
                  ▼
       ┌──────────────────────┐
       │  Almacenamiento de   │
       │  contraseña (Bcrypt) │
       └──────────┬───────────┘
                  │
                  ▼
       ┌──────────────────────┐
       │  Inicio de sesión    │
       │  Usuario + Password  │
       └──────────┬───────────┘
                  │
                  ▼
       ┌──────────────────────┐
       │ Validación de        │
       │ credenciales         │
       └──────────┬───────────┘
                  │
                  ▼
       ┌──────────────────────┐
       │ Verificación 2FA     │
       │ Código TOTP de 6     │
       │ dígitos              │
       └──────────┬───────────┘
                  │
                  ▼
       ┌──────────────────────┐
       │ Acceso autorizado    │
       │ Panel de control     │
       └──────────────────────┘
```

### 1. Registro de usuarios

El usuario completa el formulario de registro proporcionando sus datos personales, correo electrónico, nombre de usuario y contraseña.

El backend realiza las siguientes operaciones:

- Valida los datos recibidos.
    
- Comprueba la existencia de usuarios y correos duplicados.
    
- Genera un hash Bcrypt de la contraseña.
    
- Almacena la información en la base de datos.
    
- Deja el secreto 2FA pendiente de configuración.
    

### 2. Autenticación primaria

El usuario introduce sus credenciales en el formulario de inicio de sesión.

El sistema:

- Valida el token CSRF.
    
- Comprueba las credenciales proporcionadas.
    
- Verifica el hash de la contraseña almacenada.
    
- Registra el intento de autenticación.
    
- Establece el estado de autenticación primaria en la sesión.
    

### 3. Verificación del segundo factor

Una vez validada la contraseña, el sistema solicita el segundo factor.

Si el usuario todavía no tiene configurado su secreto TOTP:

- Se genera un secreto único.
    
- Se presenta un código QR para vincular Google Authenticator.
    
- Se proporciona una clave manual como alternativa.
    
- El usuario registra la cuenta en su aplicación autenticadora.
    

Posteriormente, el usuario introduce el código temporal de seis dígitos.

El backend verifica el código mediante la librería `sonata-project/google-authenticator`.

### 4. Acceso al panel de control

Cuando la verificación TOTP es satisfactoria, el sistema establece:

```
$_SESSION['2fa_verificado'] = true;
```

El archivo `Bloque_seguridad.php` comprueba que exista una sesión autenticada y que el segundo factor haya sido validado antes de permitir el acceso a las rutas protegidas.

---

## Modelo de base de datos

El proyecto utiliza una base de datos MySQL o MariaDB denominada `company_info_2fa`.

### Tabla: `usuarios`

Almacena la información de los usuarios registrados.

|Campo|Tipo|Descripción|
|---|---|---|
|`id`|INT|Identificador único del usuario.|
|`Nombre`|VARCHAR(100)|Nombre del usuario.|
|`Apellido`|VARCHAR(100)|Apellido del usuario.|
|`Sexo`|VARCHAR(10)|Información de sexo registrada.|
|`Usuario`|VARCHAR(50)|Nombre de usuario único.|
|`Correo`|VARCHAR(120)|Correo electrónico único.|
|`HashMagic`|VARCHAR(255)|Hash Bcrypt de la contraseña.|
|`secret_2fa`|VARCHAR(64)|Secreto utilizado para la autenticación TOTP.|

### Tabla: `intentos_login`

Almacena información sobre los intentos de autenticación.

|Campo|Tipo|Descripción|
|---|---|---|
|`id`|INT|Identificador del registro.|
|`Usuario`|VARCHAR(50)|Usuario asociado al intento.|
|`ip_remoto`|VARCHAR(45)|Dirección IPv4 o IPv6 de origen.|
|`deteccion_anomalia`|VARCHAR(10)|Indicador asociado al resultado del intento.|
|`fecha`|TIMESTAMP|Fecha y hora del evento.|

---

## Instalación y configuración

### Requisitos previos

- PHP 8.0 o superior.
    
- MySQL o MariaDB.
    
- Apache o un servidor web compatible con PHP.
    
- Composer.
    
- Google Authenticator u otra aplicación compatible con TOTP.
    
- WampServer, XAMPP o un entorno equivalente.
    

### 1. Clonar el repositorio

```
git clone URL_DEL_REPOSITORIO
```

Acceder al directorio:

```
cd EjemploLogin
```

### 2. Instalar dependencias

Ejecutar:

```
composer require sonata-project/google-authenticator
```

Si el repositorio incluye `composer.json` y `composer.lock`, utilizar:

```
composer install
```

### 3. Crear la base de datos

Ejecutar el siguiente script desde phpMyAdmin o la consola de MySQL:

```
CREATE DATABASE IF NOT EXISTS company_info_2fa
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE company_info_2fa;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Apellido VARCHAR(100) NOT NULL,
    Sexo VARCHAR(10) NOT NULL,
    Usuario VARCHAR(50) NOT NULL UNIQUE,
    Correo VARCHAR(120) NOT NULL UNIQUE,
    HashMagic VARCHAR(255) NOT NULL,
    secret_2fa VARCHAR(64) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS intentos_login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Usuario VARCHAR(50) NOT NULL,
    ip_remoto VARCHAR(45) NOT NULL,
    deteccion_anomalia VARCHAR(10) NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Crear el usuario de base de datos

Se recomienda utilizar una cuenta específica para la aplicación, evitando realizar conexiones con el usuario administrativo `root`.

```
CREATE USER IF NOT EXISTS 'app_2fa'@'localhost'
IDENTIFIED BY 'TU_CLAVE_SEGURA';

GRANT SELECT, INSERT, UPDATE
ON company_info_2fa.usuarios
TO 'app_2fa'@'localhost';

GRANT SELECT, INSERT
ON company_info_2fa.intentos_login
TO 'app_2fa'@'localhost';

FLUSH PRIVILEGES;
```

Para verificar los permisos:

```
SHOW GRANTS FOR 'app_2fa'@'localhost';
```

### 5. Configurar la conexión

Modificar las credenciales de conexión en:

```
clases/mysql.inc.php
```

Ejemplo:

```
$sql_host = "localhost";
$sql_name = "company_info_2fa";
$sql_user = "app_2fa";
$sql_pass = "TU_CLAVE_SEGURA";
```

**Importante:** No publicar credenciales reales, contraseñas, secretos TOTP ni información sensible en el repositorio.

### 6. Ejecutar el proyecto

Ubicar el proyecto dentro del directorio web del servidor local.

Por ejemplo, en WampServer:

```
C:/wamp64/www/EjemploLogin/
```

Iniciar Apache y MySQL y acceder desde el navegador:

```
http://localhost/EjemploLogin/
```

---

## Consideraciones de seguridad

El proyecto incorpora diferentes controles orientados a proteger la autenticación y los datos de los usuarios.

|Control|Implementación|
|---|---|
|Protección de contraseñas|Bcrypt y `password_verify()`.|
|Protección SQL Injection|Consultas preparadas mediante PDO.|
|Protección CSRF|Tokens con `random_bytes()` y `hash_equals()`.|
|Autenticación multifactor|TOTP compatible con RFC 6238.|
|Control de sesiones|Validación de autenticación primaria y 2FA.|
|Privilegios mínimos|Usuario MySQL dedicado para la aplicación.|
|Validación de entradas|Validaciones frontend y backend.|
|Auditoría|Registro de intentos de inicio de sesión.|

**Consideraciones adicionales para un entorno de producción:**

- Los secretos TOTP deben almacenarse cifrados en reposo, ya que necesitan recuperarse para validar los códigos.
    
- Las sesiones deben regenerar su identificador después de autenticar al usuario y completar el 2FA.
    
- Se recomienda implementar límites de intentos y protección contra ataques de fuerza bruta.
    
- La comunicación debe realizarse mediante HTTPS.
    
- Los secretos, credenciales y claves privadas deben mantenerse fuera del repositorio.
    
- La configuración de cookies de sesión debe incluir `HttpOnly`, `Secure` y `SameSite`.
    
- Debe existir un mecanismo seguro para recuperar o restablecer el segundo factor.
    
- Se recomienda implementar expiración y revocación de sesiones.
    

---

## Estándares y conceptos aplicados

- **RFC 6238:** TOTP (Time-Based One-Time Password).
    
- **RFC 4226:** HOTP (HMAC-Based One-Time Password), fundamento del esquema TOTP.
    
- **OWASP:** Buenas prácticas de autenticación y gestión de sesiones.
    
- **Principio de mínimo privilegio:** Restricción de permisos en la base de datos.
    
- **POO:** Separación de responsabilidades y abstracción mediante interfaces.
    

---

## Objetivos académicos

Este proyecto permite aplicar conocimientos relacionados con:

- Desarrollo de aplicaciones web utilizando PHP.
    
- Programación Orientada a Objetos.
    
- Gestión de bases de datos relacionales.
    
- Implementación de mecanismos de autenticación.
    
- Seguridad en el almacenamiento de credenciales.
    
- Protección frente a vulnerabilidades comunes en aplicaciones web.
    
- Implementación de autenticación multifactor.
    
- Gestión de sesiones y control de acceso.
    

---

## Autor

**Eloy Samaniego**  
Universidad Tecnológica de Panamá (UTP)

Proyecto académico — Desarrollo de Software VII / Ciberseguridad.

---

## Licencia

Proyecto desarrollado con fines académicos y educativos.
