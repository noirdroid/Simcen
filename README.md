# SIMCEN 2.0

Sistema de Impresion Centralizada para EMPI-FAR, modernizado sobre CakePHP 4 y PHP 8.1+, con interfaz administrativa renovada, reportes operativos, control presupuestario, trazabilidad y flujo completo de solicitudes de impresion.

## Que incluye esta version

- interfaz visual unificada con estilo moderno, ligero y consistente
- autenticacion y autorizacion por roles
- flujo de solicitudes con cola, impresion, rechazo y repositorio
- reportes ejecutivos y operativos
- control presupuestario por area y proyecto
- trazas obligatorias de acciones criticas
- salvas y restauracion de base de datos desde web y desde CLI
- configuracion portable para despliegue en `htdocs`

## Estructura importante

- `src/Controller`: logica de negocio y modulos del sistema
- `templates`: vistas del sistema
- `webroot/css/simcen-dashboard.css`: estilo global de SIMCEN 2.0
- `webroot/js/simcen-dashboard.js`: interacciones globales y normalizacion de enlaces heredados
- `src/simcen.sql`: base de datos principal con estructura y datos
- `salva/`: repositorio de salvas SQL generadas por el sistema
- `config/app_local.php`: configuracion local del entorno

## Requisitos

- PHP 8.1 o superior
- extensiones PHP: `intl`, `mbstring`, `mysqli`
- MySQL o MariaDB
- Apache con `mod_rewrite` activo
- Composer
- opcional para PDF: `wkhtmltopdf`

## Configuracion local

El proyecto ya carga `config/app_local.php` automaticamente si existe.

Variables recomendadas:

- `DEBUG=false`
- `APP_FULL_BASE_URL=http://localhost/SIMCEN 2.0`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_USERNAME=root`
- `DB_PASSWORD=`
- `DB_DATABASE=simcen`
- `TEST_DB_DATABASE=simcen_test`
- `WKHTMLTOPDF_BINARY=C:\Progra~1\wkhtmltopdf\bin\wkhtmltopdf.exe`

## Instalacion recomendada en htdocs

1. Copie la carpeta completa a `htdocs`, por ejemplo:
   `C:\xampp8\htdocs\SIMCEN 2.0`
2. Instale dependencias:
   `composer install`
3. Revise `config/app_local.php` o variables de entorno.
4. Prepare la base de datos con:
   `php bin\cake.php simcen_setup --fresh`
5. Abra el sistema en:
   `http://localhost/SIMCEN 2.0/`

## Stack validado

La validacion operativa final de esta version se ejecuto con:

- `C:\xampp8\php\php.exe`
- `C:\xampp8\mysql\bin\mysqladmin.exe`
- stack PHP 8.1 + CakePHP 4.x

## Comandos utiles

### Preparar base de datos

```powershell
php bin\cake.php simcen_setup --fresh
```

Opciones:

- `--source` para indicar otro archivo SQL
- `--database` para usar otro nombre de base
- `--fresh` para eliminar y recrear la base antes de importar

### Generar salva SQL

```powershell
php bin\cake.php simcen_backup
```

Opcional:

```powershell
php bin\cake.php simcen_backup --output C:\ruta\mi-salva.sql
```

### Restaurar desde salva SQL

```powershell
php bin\cake.php simcen_restore
```

Si no se indica archivo, usa la ultima salva en `salva/`.

```powershell
php bin\cake.php simcen_restore --file C:\ruta\salva.sql
```

## Modulo web de salvas

Desde el sistema, el modulo `Backups` permite:

- generar una salva completa
- listar salvas disponibles
- cargar un archivo `.sql` externo
- restaurar una salva
- eliminar salvas antiguas

## Portabilidad de rutas

SIMCEN 2.0 fue ajustado para no depender rigidamente del alias historico `/simcen`.

Se hizo:

- normalizacion de rutas heredadas desde PHP
- normalizacion adicional desde JavaScript para enlaces HTML antiguos
- `fullBaseUrl` configurable por entorno

Esto permite mover el proyecto a otra carpeta dentro de `htdocs` sin romper enlaces internos, siempre que Apache y CakePHP esten configurados correctamente.

## Validacion realizada

Se validaron:

- sintaxis PHP de layouts, config, vistas y clases modificadas
- carga de rutas con `php bin\cake.php routes`
- suite PHPUnit del proyecto

Estado de pruebas:

- `php vendor\bin\phpunit` ejecuta correctamente
- hay pruebas marcadas como `incomplete` heredadas del proyecto
- una prueba de panel autenticado se omite si el MySQL de pruebas no esta disponible

## Observaciones para presentacion ante jurado

- mostrar login renovado
- mostrar panel principal
- mostrar flujo de `Solicitudes`: crear, ver cola, imprimir, rechazar
- mostrar reportes
- mostrar modulo `Backups`
- demostrar instalacion con `simcen_setup`
- demostrar restauracion con `simcen_restore`

## Documentacion adicional

- `docs/arquitectura-simcen.md`
- `docs/integracion-plotters.md`
