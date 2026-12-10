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
