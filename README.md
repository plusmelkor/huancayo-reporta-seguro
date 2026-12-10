# Huancayo Reporta Seguro

Aplicación web para que los vecinos de **Huancayo, El Tambo y Chilca** reporten delitos ocurridos en la vía pública y consulten un **mapa de zonas de riesgo**. Cada reporte pasa por moderación antes de publicarse y se muestra con ubicación aproximada y, si el autor lo elige, sin su nombre.

Proyecto final del curso **Programación Web** – Universidad Continental (Huancayo, 2026).

> Esta plataforma no reemplaza la denuncia policial. En una emergencia, llama a la Central de Emergencias de la PNP: **105**.

---

## Tecnologías

| Capa | Tecnología |
| --- | --- |
| Framework (MVC) | Laravel 12 o 13 (PHP) |
| Base de datos | MySQL / MariaDB |
| Vistas | Blade + Bootstrap 5 (responsive) |
| Mapas | Leaflet + OpenStreetMap |
| Pruebas | PHPUnit |

No se necesita Node.js: los estilos y los mapas se cargan desde CDN.

---

## Funcionalidades

| Módulo | Qué hace | Rol |
| --- | --- | --- |
| Autenticación | Registro, inicio y cierre de sesión | Todos |
| Reportes | Crear, listar, ver, editar y eliminar mientras estén pendientes; foto opcional; ubicación en mapa | Ciudadano |
| Moderación | Verificar, rechazar (con motivo obligatorio) o marcar como atendido; historial de auditoría | Moderador, administrador |
| Categorías y distritos | CRUD completo | Administrador |
| Usuarios | Búsqueda y asignación de roles | Administrador |
| Mapa público | Reportes verificados con filtros por tipo, distrito y franja horaria | Público |
| Estadísticas | Totales por tipo de delito, distrito y franja horaria | Público |

---

## Instalación en Windows

### Requisitos

- **PHP 8.2 o superior** (Laravel 13 exige PHP 8.3; con PHP 8.2, Composer instala Laravel 12 automáticamente y la aplicación funciona igual).
- **Composer 2**
- **MySQL 8** o **MariaDB 10.4+**

Elige una de estas tres formas de tener PHP y MySQL.

#### Opción A: XAMPP + Composer (gratis, la más sencilla)

1. Instala **XAMPP** desde [apachefriends.org](https://www.apachefriends.org) en `C:\xampp`. Trae PHP 8.2, MariaDB y phpMyAdmin.
2. En el **XAMPP Control Panel**, pulsa **Start** en **MySQL**. Apache no es necesario.
3. Instala **Composer** con `Composer-Setup.exe` desde [getcomposer.org](https://getcomposer.org). Cuando te pida el PHP, elige `C:\xampp\php\php.exe`.
4. Abre `C:\xampp\php\php.ini` y quita el `;` del inicio de estas líneas:
   ```ini
   extension=zip
   extension=fileinfo
   ```
5. Abre una terminal nueva y comprueba que todo responde:
   ```bash
   php -v
   composer -V
   ```

#### Opción B: Laragon

1. Instala **Laragon** desde [laragon.org](https://laragon.org). Incluye PHP, Composer y MySQL. Para uso no comercial se puede usar sin licencia; solo muestra un aviso al iniciar.
2. Pulsa **Start All** y usa el botón **Terminal**, que abre la carpeta `C:\laragon\www`.

#### Opción C: instalador oficial de Laravel + MySQL

1. En **PowerShell como administrador**, ejecuta el comando de la sección *Installing PHP* de [[laravel.com/docs/installation](https://laravel.com/docs/installation)](https://laravel.com/php/docs/installation#installing-php). Instala PHP, Composer y el comando `laravel`.
2. Instala **MySQL Community Server** desde [dev.mysql.com](https://dev.mysql.com/downloads/) y anota la contraseña de `root`.

### Pasos comunes

**1. Clonar el repositorio**

```bash
git clone https://github.com/plusmelkor/huancayo-reporta-seguro.git
cd huancayo-reporta-seguro
```

**2. Instalar dependencias y crear el archivo de entorno**

```bash
composer install
copy .env.example .env
php artisan key:generate
```

> Si recibiste solo los archivos de la aplicación (sin `composer.json`), crea primero un proyecto base con `composer create-project laravel/laravel huancayo-reporta-seguro` y copia encima las carpetas `app`, `bootstrap`, `database`, `resources`, `routes` y `tests`, reemplazando los archivos.

**3. Crear la base de datos**

En phpMyAdmin, HeidiSQL o la consola de MySQL:

```sql
CREATE DATABASE huancayo_reporta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**4. Configurar `.env`**

```dotenv
APP_NAME="Huancayo Reporta Seguro"
APP_ENV=local
APP_URL=http://localhost:8000
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=huancayo_reporta
DB_USERNAME=root
DB_PASSWORD=
```

En XAMPP y Laragon, `root` viene sin contraseña. Con la opción C, escribe la que elegiste.

**5. Crear las tablas, cargar los datos y ejecutar**

```bash
php artisan migrate:fresh --seed   # tablas, catálogos y datos de demostración
php artisan storage:link           # permite mostrar las fotos subidas
php artisan serve
```

Abre **http://localhost:8000**.

### Usuarios de demostración

Contraseña de los tres: `Demo2026`

| Correo | Rol |
| --- | --- |
| `admin@demo.test` | Administrador |
| `moderador@demo.test` | Moderador |
| `vecino@demo.test` | Ciudadano |

Los reportes de demostración son **ficticios**, llevan la marca `[DEMO]` y solo se cargan con `APP_ENV=local`.

---

## Pruebas automatizadas

```bash
php artisan test
```

Las pruebas usan SQLite en memoria y no modifican la base MySQL. Verifican, entre otras cosas, que:

- un visitante no pueda reportar sin iniciar sesión;
- un reporte pendiente no aparezca en el mapa;
- el mapa no muestre al autor y redondee la ubicación;
- un ciudadano no pueda ver ni editar reportes ajenos ni entrar a moderación;
- rechazar un reporte exija un motivo;
- nadie pueda elegir su rol al registrarse.

---

## Estructura del proyecto (MVC)

```
app/
├── Models/                         MODELO (Eloquent)
│   ├── User.php                    roles: ciudadano, moderador, admin
│   ├── Reporte.php                 reporte de delito y reglas de publicación
│   ├── ReporteHistorial.php        auditoría de cambios de estado
│   ├── Categoria.php
│   └── Distrito.php
├── Http/
│   ├── Controllers/                CONTROLADOR
│   │   ├── AuthController.php
│   │   ├── ReporteController.php
│   │   ├── ModeracionController.php
│   │   ├── MapaController.php
│   │   └── Admin/                  categorías, distritos y usuarios
│   ├── Requests/                   validación de formularios
│   └── Middleware/VerificarRol.php autorización por rol
└── Policies/ReportePolicy.php      quién puede ver, editar, borrar y moderar
resources/views/                    VISTA (Blade)
routes/web.php                      rutas y middlewares
database/migrations/                esquema de la base de datos
database/seeders/                   catálogos y datos de demostración
tests/Feature/                      pruebas funcionales
```

**Flujo de una petición:** navegador → `routes/web.php` → middleware (sesión, rol, límite de intentos, CSRF) → controlador (valida y autoriza) → modelo (MySQL) → vista Blade → navegador.

---

## Seguridad

| Riesgo | Medida |
| --- | --- |
| CSRF | Token `@csrf` en todos los formularios |
| XSS | Escape automático de Blade; ventanas del mapa armadas con `textContent` |
| Inyección SQL | Eloquent y consultas parametrizadas |
| Contraseñas | Cifrado bcrypt |
| Fuerza bruta | Máximo 5 intentos por minuto en login y registro |
| Envío masivo | Máximo 5 reportes cada 10 minutos por usuario |
| Escalada de privilegios | `rol` y `estado` no admiten asignación masiva |
| Acceso indebido | Middleware de rol y política por reporte |
| Archivos | Solo imágenes JPG, PNG o WEBP de hasta 2 MB, con nombre aleatorio |

## Ética y privacidad desde el diseño

- **Presunción de inocencia:** el formulario no tiene campos para nombres ni fotos de presuntos autores, y todo reporte se modera antes de publicarse.
- **Protección de datos (Ley N.º 29733):** solo se piden nombre, correo y contraseña; el anonimato viene activado y el mapa público redondea la ubicación a unos 100 m.
- **No reemplaza la denuncia:** cada pantalla orienta a denunciar ante la PNP.
- **Sin estigmatizar barrios:** las estadísticas se muestran por distrito y franja horaria, sin calificar vecindarios.

---

## Solución de problemas

| Mensaje | Qué hacer |
| --- | --- |
| `'composer' no se reconoce como comando` | Cierra y vuelve a abrir la terminal; si sigue, reinstala Composer marcando la opción de agregarlo al PATH. |
| `could not find driver` | En `php.ini`, quita el `;` de `extension=pdo_mysql`. |
| `SQLSTATE[HY000] [2002]` | MySQL no está encendido: inícialo en XAMPP o Laragon. |
| `Access denied for user 'root'` | Revisa `DB_USERNAME` y `DB_PASSWORD` en `.env`. |
| `requires php ^8.3` | Tu PHP es 8.2: usa `composer create-project laravel/laravel` (instala Laravel 12) o actualiza PHP. |
| Las fotos no se ven | Ejecuta `php artisan storage:link`. |

---

## Créditos y licencias

| Recurso | Licencia |
| --- | --- |
| Laravel | MIT |
| Bootstrap 5 | MIT |
| Leaflet | BSD-2-Clause |
| Datos de OpenStreetMap | ODbL 1.0 (atribución visible en el mapa) |

Detalle en [`CREDITOS.md`](CREDITOS.md).

## Autor

**Aldo Fabrizio Borrero Rojas** – Programación Web, Universidad Continental.
Docente: Christian Alonso Vega Cervantes.
