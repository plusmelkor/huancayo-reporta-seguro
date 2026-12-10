# Bitácora del proyecto – Huancayo Reporta Seguro

Registro de las actividades de instalación y desarrollo, en orden cronológico.

## Resumen

| Fecha | Hora | Actividad | Resultado |
| --- | --- | --- | --- |
| 10/12/2026 | 10:30 | Instalación de XAMPP 8.5.13 | Instalado en `C:\xampp` |
| 10/12/2026 | 10:49 | Configuración de `php.ini` | Extensiones requeridas por Laravel y Composer activadas |
| 10/12/2026 | 10:57 | Instalación de Composer | Instalado desde [getcomposer.org/download](https://getcomposer.org/download/) |
| 10/12/2026 | 11:13 | Comprobación de la instalación | `php -v` y `composer -V` ejecutados |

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
