# Bitácora del proyecto – Huancayo Reporta Seguro

Registro de las actividades de instalación y desarrollo, en orden cronológico.

## Resumen

| Fecha | Hora | Actividad | Resultado |
| --- | --- | --- | --- |
| 10/12/2026 | 10:30 | Instalación de XAMPP 8.5.13 | Instalado en `C:\xampp` |
| 10/12/2026 | 10:49 | Configuración de `php.ini` | Extensiones requeridas por Laravel y Composer activadas |
| 10/12/2026 | 10:57 | Instalación de Composer | Instalado desde [getcomposer.org/download](https://getcomposer.org/download/) |
| 10/12/2026 | 11:13 | Comprobación de la instalación | `php -v` y `composer -V` ejecutados |
| 10/12/2026 | 12:08 | Instalación de Git 2.56.1.2 | Instalado desde [git-scm.com/download/win](https://git-scm.com/download/win) |
| 10/12/2026 | 12:32 | Comprobación y configuración de Git | `git --version` ejecutado; nombre y correo de los commits configurados |
| 10/12/2026 | 12:39 | Creación del proyecto Laravel y vinculación con el repositorio | Proyecto en `C:\proyectos\huancayo-reporta-seguro` conectado a GitHub |
| 10/12/2026 | 13:03 | Primer commit del proyecto completo | Proyecto Laravel base subido a GitHub |
| 10/12/2026 | 16:15 | Base de datos, `.env` y primera ejecución | Sistema funcionando en `http://127.0.0.1:8000` |
| 10/12/2026 | 16:33 | Pruebas automáticas | 14 de 14 pruebas aprobadas (41 aserciones), tras corregir la prueba de ubicación fuera de Huancayo |
| 10/12/2026 | 16:49 | Prueba manual por roles | 15 de 15 pruebas aprobadas; se corrigieron la zona horaria y el idioma de las fechas |

## Detalle

### 10/12/2026 · 10:30 – Instalación de XAMPP

- Versión: XAMPP 8.5.13.
- Ruta de instalación: `C:\xampp`. Se evitó `C:\Program Files` por las restricciones de permisos del Control de cuentas de usuario (UAC) de Windows.

### 10/12/2026 · 10:49 – Configuración de `php.ini`

Se activaron las extensiones que necesitan Laravel y Composer, retirando el `;` del inicio de cada línea en `C:\xampp\php\php.ini`:

```diff
- ;extension=zip
+ extension=zip
- ;extension=fileinfo
+ extension=fileinfo
```

| Extensión | Motivo |
| --- | --- |
| `zip` | Composer la usa para descomprimir los paquetes que descarga. |
| `fileinfo` | Laravel la exige para instalarse y la usa para validar que las fotos subidas sean imágenes. |

### 10/12/2026 · 10:57 – Instalación de Composer

- Fuente: [getcomposer.org/download](https://getcomposer.org/download/).
- Tipo de instalación: recomendada (sin «Developer mode»).
- PHP utilizado: `C:\xampp\php\php.exe`.

### 10/12/2026 · 11:13 – Comprobación de la instalación

Se verificó desde una terminal nueva que PHP y Composer responden:

```bash
php -v
composer -V
```

Resultado:

![Salida de php -v y composer -V en la terminal, con las versiones instaladas de PHP y Composer](docs/img/instalacion-completa-php-composer.jpg)

### 10/12/2026 · 12:08 – Instalación de Git

Git se usa para llevar el historial de commits del proyecto y subirlo al repositorio de GitHub.

- Versión: Git for Windows 2.56.1.2.
- Fuente: [git-scm.com/download/win](https://git-scm.com/download/win).
- Opciones del instalador (se mantuvieron las predeterminadas):

| Pantalla | Opción elegida | Motivo |
| --- | --- | --- |
| PATH | Git from the command line and also from 3rd-party software | Permite usar `git` desde CMD y PowerShell. |
| SSH | Use bundled OpenSSH | La conexión con GitHub se hace por HTTPS. |
| HTTPS | Native Windows Secure Channel | Usa los certificados de Windows. |
| Saltos de línea | Checkout Windows-style, commit Unix-style | Recomendado en Windows; el repositorio queda con LF. |
| Terminal de Git Bash | MinTTY | No afecta: se trabaja en CMD. |
| `git pull` | Merge | Opción más segura para un solo desarrollador. |
| Credenciales | Git Credential Manager | Inicia sesión en GitHub por el navegador y guarda el acceso. |
| Opciones extra | File system caching | Mejora el rendimiento. |

### 10/12/2026 · 12:32 – Comprobación y configuración de Git

En una ventana nueva de CMD se comprobó la instalación y se configuró la identidad que aparecerá en los commits:

```bash
git --version
git config --global user.name "Aldo Borrero"
git config --global user.email "aldo.borrero.rojas@gmail.com"
```

Resultado:

![Salida de git --version (git version 2.56.1.windows.2) y configuración del nombre y correo de Git en CMD](docs/img/instalacion-y-configuracion-git.jpg)

### 10/12/2026 · 12:39 – Creación del proyecto Laravel y vinculación con el repositorio

El repositorio de GitHub solo contenía los archivos propios del proyecto (código, documentación e imágenes), sin `composer.json` ni la carpeta `vendor`. Por eso se creó primero un proyecto Laravel base con Composer y luego se copiaron encima los archivos del repositorio, incluida la carpeta oculta `.git`, para que el proyecto quedara conectado a GitHub.

Comandos ejecutados en PowerShell:

```powershell
# 1. Crear el proyecto Laravel base
mkdir C:\proyectos
cd C:\proyectos
composer create-project laravel/laravel huancayo-reporta-seguro

# 2. Clonar el repositorio y copiar sus archivos sobre el proyecto
git clone https://github.com/plusmelkor/huancayo-reporta-seguro.git repo-temp
robocopy repo-temp huancayo-reporta-seguro /E
Remove-Item repo-temp -Recurse -Force

# 3. Comprobar la vinculación con GitHub
cd huancayo-reporta-seguro
git status
```

| Comando | Función |
| --- | --- |
| `composer create-project` | Descarga Laravel y sus dependencias (`vendor`) y genera el archivo `.env`. |
| `git clone` | Descarga el repositorio de GitHub en una carpeta temporal. |
| `robocopy … /E` | Copia todos los archivos y subcarpetas del repositorio sobre el proyecto, reemplazando los de Laravel base. |
| `Remove-Item … -Recurse -Force` | Elimina la carpeta temporal. |
| `git status` | Confirma que la carpeta es un repositorio Git en la rama `main` y lista los archivos de Laravel base aún no subidos. |

Resultado:

![Creación del proyecto Laravel y vinculación con el repositorio: captura 1 de 4](docs/img/creacion-vinculacion-repositorio01.jpg)

![Creación del proyecto Laravel y vinculación con el repositorio: captura 2 de 4](docs/img/creacion-vinculacion-repositorio02.jpg)

![Creación del proyecto Laravel y vinculación con el repositorio: captura 3 de 4](docs/img/creacion-vinculacion-repositorio03.jpg)

![Creación del proyecto Laravel y vinculación con el repositorio: captura 4 de 4](docs/img/creacion-vinculacion-repositorio04.jpg)

### 10/12/2026 · 13:03 – Primer commit del proyecto completo

Se registraron en Git los archivos del Laravel base que aún no estaban en el repositorio y se subieron a GitHub. Antes del commit se comprobó con `git status` que no aparecieran `.env` (contiene claves) ni `vendor/` (dependencias); ambos quedan excluidos por el `.gitignore` de Laravel.

```powershell
git status
git add .
git commit -m "Agrega proyecto Laravel base completo"
git push
```

| Comando | Función |
| --- | --- |
| `git status` | Lista los archivos nuevos o modificados. |
| `git add .` | Prepara todos los cambios para el commit. |
| `git commit -m "…"` | Guarda los cambios en el historial con un mensaje descriptivo. |
| `git push` | Sube el commit a GitHub. La primera vez se inició sesión en GitHub desde el navegador (Git Credential Manager). |

Resultado:

![Primer commit y git push del proyecto Laravel completo a GitHub](docs/img/proyecto-completo.jpg)

### 10/12/2026 · 16:15 – Base de datos, configuración del `.env` y primera ejecución

**1. Creación de la base de datos**

Con Apache y MySQL encendidos en el panel de XAMPP, se creó la base de datos desde phpMyAdmin (`http://localhost/phpmyadmin`):

| Campo | Valor |
| --- | --- |
| Nombre | `huancayo_reporta_seguro` |
| Cotejamiento | `utf8mb4_unicode_ci` |

Se eligió `utf8mb4_unicode_ci` porque admite cualquier carácter (tildes, ñ y emojis), compara textos sin distinguir mayúsculas de minúsculas y es el cotejamiento que Laravel usa por defecto en `config/database.php`.

**2. Configuración del archivo `.env`**

Se reemplazó la conexión por defecto (SQLite) por la de MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=huancayo_reporta_seguro
DB_USERNAME=root
DB_PASSWORD=
```

El archivo `.env` no se sube al repositorio, porque está excluido en `.gitignore`.

**3. Migraciones, datos de prueba y ejecución**

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

| Comando | Función |
| --- | --- |
| `php artisan migrate:fresh --seed` | Crea todas las tablas y carga las categorías, los distritos, los usuarios de prueba y los reportes de demostración. |
| `php artisan storage:link` | Enlaza `storage/app/public` con `public/storage` para que se muestren las fotos de los reportes. |
| `php artisan serve` | Inicia el servidor de desarrollo en `http://127.0.0.1:8000`. |

Usuarios de prueba:

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | admin@demo.test | Demo2026 |
| Moderador | moderador@demo.test | Demo2026 |
| Vecino | vecino@demo.test | Demo2026 |

Resultado: el sistema quedó funcionando en `http://127.0.0.1:8000`.

![Creación de la base de datos huancayo_reporta_seguro en phpMyAdmin](docs/img/creacion-base-datos.jpg)

![Preparación de la base de datos con migraciones y datos de prueba](docs/img/preparacion-test.jpg)

![Migraciones ejecutadas, datos de demostración cargados con DemoSeeder, enlace de storage creado y servidor iniciado en http://127.0.0.1:8000](docs/img/sever.jpg)

![Huancayo Reporta Seguro en ejecución en el navegador](docs/img/en-ejecucion.jpg)

### 10/12/2026 · 16:33 – Pruebas automáticas

Se ejecutaron las pruebas automáticas del proyecto:

```powershell
php artisan test
```

**Primera ejecución: 13 de 14 pruebas aprobadas.**

Falló `no se acepta una ubicacion fuera de huancayo` con el mensaje `Session missing error: latitud`.

![Primera ejecución de php artisan test: 13 pruebas aprobadas y 1 fallida](docs/img/pruebas-automaticas-01.jpg)

- **Causa:** era un error en la prueba, no en el sistema. Usaba las coordenadas de Lima (-12.0464, -77.0428) como ejemplo de ubicación externa y esperaba que la latitud y la longitud fueran rechazadas. La latitud de Lima está dentro del rango permitido para Huancayo (-12.20 a -11.95); Lima está al oeste, no al norte ni al sur. Por eso el sistema rechazó correctamente solo la longitud.
- **Corrección:** en `tests/Feature/ReporteTest.php` se reemplazaron las coordenadas por las de Cusco (-13.5320, -71.9675), cuya latitud y longitud quedan fuera del área de Huancayo. La validación del sistema (`ReporteRequest`) no se modificó.

**Segunda ejecución: 14 de 14 pruebas aprobadas** (41 aserciones, 0,63 s).

| Grupo | Pruebas | Qué comprueban |
| --- | --- | --- |
| `Unit\ExampleTest` | 1 | Prueba base de Laravel. |
| `Feature\ExampleTest` | 1 | Las páginas públicas responden. |
| `Feature\ReporteTest` | 12 | Autenticación, validación de ubicación, estado inicial pendiente, privacidad del mapa público, permisos por rol, moderación con historial y registro sin elección de rol. |

![Segunda ejecución de php artisan test: 14 pruebas aprobadas con 41 aserciones](docs/img/pruebas-automaticas-02.jpg)

### 10/12/2026 · 16:49 – Prueba manual por roles

Se recorrió la aplicación en el navegador con cada tipo de usuario, con el servidor de desarrollo en `http://127.0.0.1:8000`.

#### A. Visitante sin sesión

| # | Prueba | Resultado esperado | Resultado |
| --- | --- | --- | --- |
| 1 | Página de inicio (`/`) | Carga el inicio con los últimos reportes verificados | ✅ Correcto |
| 2 | Mapa (`/mapa`) | Muestra solo los reportes verificados, con ubicación aproximada y sin autor | ✅ Correcto: 7 reportes |
| 3 | Estadísticas (`/estadisticas`) | Muestra totales por tipo de delito, franja horaria y distrito | ✅ Correcto |
| 4 | Crear reporte sin sesión (`/reportes/create`) | Redirige al inicio de sesión | ✅ Correcto: redirige a `/login` |

![Página de inicio para visitantes](docs/img/manual-01-inicio.jpg)

![Mapa de zonas de riesgo con 7 reportes verificados](docs/img/manual-02-mapa.jpg)

![Estadísticas por tipo de delito, franja horaria y distrito](docs/img/manual-03-estadisticas.jpg)

![Redirección al inicio de sesión al intentar crear un reporte sin sesión](docs/img/manual-04-requiere-login.jpg)

#### B. Vecino (`vecino@demo.test`)

| # | Prueba | Resultado esperado | Resultado |
| --- | --- | --- | --- |
| 5 | Crear un reporte (`/reportes/create`) | Se guarda con ubicación en el mapa, anonimato y declaración de veracidad | ✅ Correcto: reporte #10 creado |
| 6 | Estado del reporte creado | Queda «Pendiente de revisión» y se registra en el historial | ✅ Correcto |
| 7 | Editar el reporte (`/reportes/10/edit`) | Permite editar mientras siga pendiente | ✅ Correcto |
| 8 | Entrar a `/admin/categorias` | Acceso denegado (403) | ✅ Correcto: «Acceso no permitido» |

![Formulario de nuevo reporte con ubicación, anonimato y declaración de veracidad](docs/img/manual-05-crear-reporte.jpg)

![Reporte #10 enviado y pendiente de revisión, con su historial](docs/img/manual-06-reporte-pendiente.jpg)

![Edición del reporte #10 mientras sigue pendiente](docs/img/manual-07-editar-reporte.jpg)

![Página de acceso no permitido al intentar entrar a la administración como vecino](docs/img/manual-08-acceso-denegado.jpg)

Observaciones:

- **Hora del reporte:** el reporte figura enviado a las 22:18, cuando la hora local era cerca de las 17:18, es decir, 5 horas más. Laravel usa por defecto la zona horaria UTC, y Perú está en UTC−5. Se corrigió configurando `'timezone' => 'America/Lima'` en `config/app.php`. Los reportes creados antes del cambio conservan la hora en UTC.
- **Foto:** el reporte se envió sin foto, por lo que la carga de imágenes queda pendiente de probar.

#### C. Moderador (`moderador@demo.test`)

| # | Prueba | Resultado esperado | Resultado |
| --- | --- | --- | --- |
| 9 | Bandeja de moderación (`/moderacion`) | Lista los reportes pendientes con filtros por distrito y tipo | ✅ Correcto: 3 pendientes, incluido el #10 |
| 10 | Verificar el reporte #10 | Pasa a «Verificado» y aparece en el mapa público sin autor | ✅ Correcto: el mapa pasó de 7 a 8 reportes |
| 11 | Rechazar el reporte #9 sin motivo | No se permite; pide el motivo del rechazo | ✅ Correcto: «Indica el motivo del rechazo» |

![Bandeja de moderación con los reportes pendientes de revisión](docs/img/manual-09-moderacion.jpg)

![Reporte #10 verificado y publicado en el mapa sin datos del autor](docs/img/manual-10-reporte-verificado.jpg)

![Intento de rechazo sin motivo: el sistema exige indicarlo](docs/img/manual-11-rechazo-sin-motivo.jpg)

Observaciones:

- **Fechas relativas en inglés y en el futuro:** la columna «Recibido» mostraba «3 hours from now». Hubo dos causas:
  1. Los reportes se guardaron con la hora UTC antes de cambiar la zona horaria a `America/Lima`, por eso aparecen 5 horas en el futuro.
  2. Las fechas relativas se mostraban en inglés.
- **Corrección:**
  - Se configuró `APP_LOCALE=es` en `.env` y se agregó `Carbon::setLocale(config('app.locale'))` en `app/Providers/AppServiceProvider.php`.
  - Se regeneró la base de datos con `php artisan migrate:fresh --seed`, para que los datos de demostración se creen con la hora de Lima.

#### D. Administrador (`admin@demo.test`)

| # | Prueba | Resultado esperado | Resultado |
| --- | --- | --- | --- |
| 12 | Categorías (`/admin/categorias`) | Permite crear, editar y eliminar categorías | ✅ Creación correcta: se agregó «Raqueteo». La edición y la eliminación están disponibles en la tabla |
| 13 | Distritos (`/admin/distritos`) | Lista los distritos con su centro en el mapa, su número de reportes y su estado | ✅ Correcto: Chilca, El Tambo y Huancayo activos |
| 14 | Usuarios y roles (`/admin/usuarios`) | Permite asignar el rol de cada usuario, pero no cambiar el propio | ✅ Correcto: el administrador figura como «Administrador (tú)», sin selector de rol |

![Categoría «Raqueteo» creada en la administración de categorías](docs/img/manual-12-crud-categorias.jpg)

![Administración de distritos](docs/img/manual-13-distritos.jpg)

![Administración de usuarios y roles](docs/img/manual-14-cambio-rol.jpg)

#### E. Diseño responsivo

| # | Prueba | Resultado esperado | Resultado |
| --- | --- | --- | --- |
| 15 | Vista de celular con las herramientas de desarrollo de Chrome (F12, *Toggle device toolbar*), a 562 px de ancho | El menú se convierte en botón desplegable y las tarjetas se apilan en una columna | ✅ Correcto |

![Página de inicio en vista de celular, con menú desplegable y tarjetas apiladas](docs/img/manual-15-responsive.jpg)

#### Resumen de la prueba manual

Se aprobaron las 15 pruebas: 4 del visitante, 4 del vecino, 3 del moderador, 3 del administrador y 1 de diseño responsivo. Durante la prueba se corrigieron dos detalles de configuración: la zona horaria (`America/Lima`) y el idioma de las fechas (`es`).
