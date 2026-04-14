# SisDoc — Sistema de Registro y Distribución de Documentos
**Arquitectura MVC | PHP + MySQL**

---

## Requisitos
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.4+
- Apache con mod_rewrite habilitado (o Nginx equivalente)

---

## Instalación

### 1. Base de datos
```sql
mysql -u root -p < sql/schema.sql
```
O importar `sql/schema.sql` desde phpMyAdmin.

### 2. Configuración
Edite `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'su_contraseña');
define('DB_NAME', 'sistema_documentos');
```

Edite `config/app.php` según su entorno:
```php
define('BASE_URL', 'http://localhost/sistema_documentos/public');
```

### 3. Servidor web
Apunte el DocumentRoot a `/public` o acceda como:
```
http://localhost/sistema_documentos/public/
```

---

## Credenciales por defecto

| Usuario    | Contraseña | Rol          |
|------------|------------|--------------|
| `admin`    | `password` | Administrador|
| `operador` | `password` | Operador     |

---

## Estructura del Proyecto

```
sistema_documentos/
├── sql/
│   └── schema.sql              # Base de datos completa
├── config/
│   ├── database.php            # Conexión (Singleton)
│   └── app.php                 # Configuración, sesiones, helpers
├── app/
│   ├── models/
│   │   ├── Model.php           # Clase base abstracta
│   │   ├── DocumentoModel.php  # CRUD documentos + seguimiento
│   │   ├── GuiaModel.php       # Gestión de guías/remitos
│   │   ├── DespachoModel.php   # Despachos
│   │   └── AuthModel.php       # Autenticación
│   ├── controllers/
│   │   ├── Controller.php      # Clase base
│   │   ├── AuthController.php  # Login / Logout
│   │   ├── DocumentoController.php
│   │   ├── GuiaController.php
│   │   └── HomeController.php  # Dashboard
│   └── views/
│       ├── partials/           # Header y footer
│       ├── auth/login.php
│       ├── home/index.php      # Dashboard
│       ├── documentos/         # Listado, formulario, detalle
│       └── guias/              # Listado, formulario, detalle
└── public/
    ├── index.php               # Front Controller (Router)
    ├── .htaccess
    ├── css/style.css
    └── js/app.js
```

---

## Flujo del Sistema

```
1. Recepción → Registro (estado: Pendiente de entrega)
2. Agrupar documentos por despacho → Generar Guía (GUIA-0001)
3. Enviar documentos → estado: Cargo de envío
4a. Devuelven cargo firmado → estado: Cargo devuelto entregado
4b. No recepciona → estado: No recepcionado + Notificación
```

---

## Estados del Documento

| Estado                     | Descripción                                  |
|----------------------------|----------------------------------------------|
| Pendiente de entrega       | Recién registrado, esperando ser enviado     |
| Cargo de envío             | Incluido en una guía y enviado al despacho   |
| Cargo devuelto entregado   | El despacho firmó el cargo de recepción      |
| No recepcionado            | El despacho rechazó o no firmó la recepción  |

---

## Roles de Usuario

| Rol        | Permisos                                              |
|------------|-------------------------------------------------------|
| consultor  | Solo visualización                                    |
| operador   | Registrar, cambiar estados, generar guías             |
| admin      | Todo lo anterior + gestión de usuarios y auditoría   |
