# 🔐 Laboratorio: Desarrollo y Pruebas de una API REST con PHP y Postman

## 📌 Introducción

Este laboratorio tiene como objetivo construir una API REST en PHP con autenticación basada en tokens JWT (JSON Web Tokens), implementando una arquitectura stateless segura. La aplicación permite gestionar un CRUD completo de productos, protegiendo cada endpoint mediante validación de tokens y asegurando las contraseñas con hashing bcrypt.

---

## 🧠 Arquitectura del Sistema

### 🔑 Autenticación con JWT

Implementa un sistema de login que genera tokens firmados con la librería `firebase/php-jwt`. Cada token contiene datos del usuario y expira en 1 hora.

### 🛡️ Middleware de Seguridad

Un archivo `seguridad.php` actúa como guardián perimetral, verificando el token JWT antes de permitir el acceso a cualquier recurso de la API.

### 📦 CRUD de Productos

Permite crear, listar, actualizar y eliminar productos mediante los métodos HTTP POST, GET, PUT y DELETE, todos protegidos por autenticación JWT.

### 🗄️ Base de Datos

Almacena usuarios con contraseñas cifradas mediante `password_hash()` con `PASSWORD_BCRYPT`, y productos con código, nombre, precio y cantidad.

---

## 🎯 Objetivo del Laboratorio

Desarrollar una API REST segura en PHP que implemente autenticación stateless con JWT, hashing de contraseñas con bcrypt, un punto de entrada único (Front Controller) y pruebas completas con Postman demostrando escenarios positivos y negativos.

---

## ⚙️ Prerrequisitos

### 🧩 Entorno de Desarrollo

* 🐘 PHP 8.0 o superior
* 🗄️ MySQL o MariaDB
* 🌐 WampServer o XAMPP
* 📦 Composer
* 💻 Visual Studio Code
* 🧪 Postman

---

## 📦 Dependencias Utilizadas

Instalar dependencias con Composer:

```bash
composer require firebase/php-jwt --with-all-dependencies
```

Bibliotecas utilizadas:

* `firebase/php-jwt` v7.1 — Generación y validación de tokens JWT
* PHP PDO — Conexión segura a MySQL con consultas preparadas
* Composer Autoload PSR-4 — Carga automática de clases

---

## 🛠️ Configuración del Proyecto

### 1️⃣ Clonar el repositorio base

```bash
git clone https://github.com/Salomon2514/JWT_API.git EJEMPLOTOKENS
cd EJEMPLOTOKENS
```

### 2️⃣ Inicializar Composer

```bash
composer init
composer require firebase/php-jwt --with-all-dependencies
composer dump-autoload
```

### 3️⃣ Crear archivo de configuración de credenciales

Crear `config.php` en la raíz del proyecto (nunca subir al repositorio):

```php
<?php
define('JWT_SECRET_KEY', 'clave_super_secreta_laboratorio_jwt_2026_universidad');
```

### 4️⃣ Configurar conexión a la base de datos

Editar `Modelo/conexion.php`:

```php
$sql_host = "localhost";
$sql_name = "company_info";
$sql_user = "root";
$sql_pass = "";
```

### 5️⃣ Agregar config.php al .gitignore

```
/vendor/
config.php
```

---

## 🗄️ Base de Datos

### Crear Base de Datos y Tablas

```sql
CREATE DATABASE IF NOT EXISTS company_info;
USE company_info;

CREATE TABLE IF NOT EXISTS productos (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    codigo   VARCHAR(20)   NOT NULL,
    producto VARCHAR(100)  NOT NULL,
    precio   DECIMAL(10,2) NOT NULL,
    cantidad INT           NOT NULL
);

CREATE TABLE IF NOT EXISTS usuarios (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
```

### Estructura de la tabla `productos`

La tabla almacena:

* `id` — Identificador único autoincrementable
* `codigo` — Código del producto
* `producto` — Nombre del producto
* `precio` — Precio decimal
* `cantidad` — Cantidad en inventario

---

## 📁 Estructura del Proyecto

```
EJEMPLOTOKENS/
├── Modelo/
│   ├── conexion.php          # Clase mod_db con PDO
│   ├── Productos.php         # Modelo ObjProductos (CRUD)
│   ├── SanitizarEntrada.php  # Sanitización XSS
│   └── ValidarForm.php       # Validación de formularios
├── Router/
│   └── ProductosController.php  # Controlador CRUD
├── src/
│   └── AuthService.php       # Clase JWT + Interfaz AuthInterface
├── vendor/                   # Dependencias Composer
├── config.php                # Clave secreta JWT (no subir)
├── seguridad.php             # Middleware verificación de token
├── login.php                 # Endpoint de autenticación
├── index.php                 # Front Controller
├── .gitignore
└── composer.json
```

---

## 🔐 Funcionamiento del JWT

### Login / Obtención del Token

1. El cliente envía `usuario` y `clave` por POST.
2. El sistema verifica las credenciales con `password_verify()`.
3. Si son válidas, genera un token JWT firmado con HS256.
4. El cliente recibe el token y lo usa en cada request.

### Acceso a Recursos Protegidos

1. El cliente envía el token en el header `Authorization: Bearer <token>`.
2. `index.php` llama a `verificarToken()` en `seguridad.php`.
3. Si el token es válido, se deriva la petición al controlador.
4. Si el token es inválido o falta, responde `401 Acceso denegado`.

---

## 🚀 Ejecución del Proyecto

Iniciar Apache y MySQL desde WampServer.

Acceder desde Postman:

```
http://localhost/EJEMPLOTOKENS/
```

---

## 🧪 Pruebas con Postman

### Obtener Token (Login)

```
POST http://localhost/EJEMPLOTOKENS/login.php
Body: x-www-form-urlencoded
  usuario = admin
  clave   = admin123
```

**Respuesta:**
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

---

### Escenario Negativo — Sin token (401)

```
GET http://localhost/EJEMPLOTOKENS/index.php
Sin header Authorization
```

**Respuesta:**
```json
{
  "success": false,
  "message": "Token requerido. Acceso denegado."
}
```

---

### POST — Crear Producto

```
POST http://localhost/EJEMPLOTOKENS/index.php
Headers: Authorization: Bearer <token>
         Content-Type: application/json
Body:
{
  "codigo": "A001",
  "producto": "Mouse optico",
  "precio": 10.50,
  "cantidad": 5
}
```

**Respuesta:** `201 Created`
```json
{ "success": true, "message": "Producto creado exitosamente" }
```

---

### GET — Listar Productos

```
GET http://localhost/EJEMPLOTOKENS/index.php
Headers: Authorization: Bearer <token>
```

**Respuesta:** `200 OK`
```json
{
  "success": true,
  "total": 1,
  "data": [{ "id": 1, "codigo": "A001", "producto": "Mouse optico", ... }]
}
```

---

### PUT — Actualizar Producto

```
PUT http://localhost/EJEMPLOTOKENS/index.php
Headers: Authorization: Bearer <token>
         Content-Type: application/json
Body:
{
  "id": 1,
  "codigo": "A001",
  "producto": "Mouse inalambrico",
  "precio": 15.00,
  "cantidad": 10
}
```

**Respuesta:** `200 OK`
```json
{ "success": true, "message": "Producto actualizado exitosamente" }
```

---

### DELETE — Eliminar Producto

```
DELETE http://localhost/EJEMPLOTOKENS/index.php
Headers: Authorization: Bearer <token>
         Content-Type: application/json
Body:
{ "id": 1 }
```

**Respuesta:** `200 OK`
```json
{ "success": true, "message": "Producto eliminado exitosamente" }
```

---

## 🛡️ Medidas de Seguridad Implementadas

* Tokens JWT firmados con HS256 y expiración de 1 hora.
* Contraseñas almacenadas con `password_hash()` usando `PASSWORD_BCRYPT`.
* Verificación de contraseñas con `password_verify()`.
* Consultas preparadas con PDO para prevenir inyección SQL.
* Sanitización de entradas contra ataques XSS.
* Archivo `config.php` excluido del repositorio con `.gitignore`.
* Middleware perimetral que bloquea acceso sin token válido.
* Respuestas `401 Unauthorized` para accesos no autorizados.

---

## ⚠️ Problemas Encontrados y Soluciones

### ❌ Error: `firebase/php-jwt` bloqueado por aviso de seguridad

**Solución:**
```bash
composer require firebase/php-jwt --with-all-dependencies
```

### ❌ Error: `Class "App\AuthService" not found`

**Solución:**
Verificar que el namespace en `composer.json` coincida con el del archivo `AuthService.php` y regenerar el autoload:
```bash
composer dump-autoload
```

### ❌ Error: `Provided key is too short`

**Solución:**
La v7.1 de firebase/php-jwt exige mínimo 32 caracteres en la clave secreta. Usar una clave larga en `config.php`.

### ❌ Error: Tabla `usuarios` no existe

**Solución:**
Ejecutar el script SQL de creación de tablas en phpMyAdmin antes de hacer el primer login.

### ❌ Estructura anidada al clonar el repo

**Solución:**
```bash
xcopy Ejemplo_API_REST-main\*.* . /E /H /Y
xcopy Ejemplo_API_REST-main\Modelo Modelo /E /H /Y
xcopy Ejemplo_API_REST-main\Router Router /E /H /Y
rmdir /S /Q Ejemplo_API_REST-main\Ejemplo_API_REST-main
```

---

## 📚 Referencias

* https://www.php.net
* https://getcomposer.org
* https://github.com/firebase/php-jwt
* https://github.com/Salomon2514/JWT_API
* https://www.youtube.com/watch?v=Y9jkkfGjbzQ
* https://packagist.org

---

## 📅 Fecha de Ejecución

Junio 2026

---

## 👨‍💻 Autor

Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá.

**Nombre:** Jamir Montenegro
**Correo:** jamir.montenegro@utp.ac.pa
**Carrera:** Licenciatura en Desarrollo y Gestión de Software
**Universidad:** Universidad Tecnológica de Panamá (UTP)
