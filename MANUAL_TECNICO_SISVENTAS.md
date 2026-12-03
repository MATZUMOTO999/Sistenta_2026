# Manual técnico y de uso de SISVENTAS

Versión del documento: 1.0  
Fecha: 3 de diciembre de 2026  
Base de datos documentada: `tienda_virtual`  
Entorno principal: Windows + WAMP64 + Apache + PHP + MySQL/MariaDB

## 1. Propósito del manual

Este manual describe cómo instalar, configurar, operar y mantener SISVENTAS. Está dirigido a técnicos informáticos, administradores de servidores y usuarios con permiso de administración.

El sistema permite:

- Iniciar sesión con correo y contraseña.
- Diferenciar usuarios administradores y clientes.
- Administrar usuarios y estados de cuenta.
- Administrar categorías de productos.
- Administrar productos, precios, descripción y stock.
- Consultar ventas registradas.
- Navegar por la tienda pública.
- Cerrar sesiones activas al desactivar una cuenta.

Las funciones que aparecen en `config/routes.php` pero no tienen controladores o vistas implementados en el directorio actual no deben considerarse disponibles hasta que se complete su desarrollo.

## 2. Arquitectura del sistema

SISVENTAS utiliza una arquitectura MVC propia en PHP.

| Componente | Ubicación | Función |
|---|---|---|
| Punto de entrada | `public/index.php` | Recibe las solicitudes web y arranca la aplicación. |
| Núcleo | `core/` | Contiene el enrutador, controladores base, modelo base y autenticación. |
| Controladores | `app/controllers/` | Procesan solicitudes y coordinan modelos y vistas. |
| Modelos | `app/models/` | Ejecutan consultas contra MySQL mediante PDO. |
| Vistas | `app/views/` | Contienen las páginas HTML/PHP. |
| Configuración | `config/config.php` | Contiene URL base y parámetros de conexión. |
| Rutas auxiliares | `config/routes.php` | Inventario de rutas legadas o previstas; no es usado directamente por `core/App.php` en la implementación actual. |
| Recursos públicos | `public/assets/`, `public/img/`, `public/images/` | Contienen CSS, JavaScript, imágenes y librerías. |
| Dependencias | `vendor/` | Librerías instaladas por Composer. |
| Backups locales | `backups/` | Contiene copias previas de configuración PHP y metadatos. |

El enrutamiento principal se realiza de forma dinámica por `core/App.php`:

```text
/administrador/controlador/metodo/parametro
```

Ejemplos:

```text
/admin/usuarios
/admin/usuarios/nuevo
/admin/categorias
/admin/productos
/admin/ventas
/tienda
/login
```

`App.php` convierte el primer segmento en el módulo, el segundo en el controlador y el tercero en el método. Los parámetros siguientes se envían al método.

## 3. Requisitos mínimos

### Software recomendado

- Windows con WAMP64 o un entorno equivalente.
- Apache con `mod_rewrite` habilitado.
- PHP 7.4 o superior.
- MySQL 8.4 recomendado según las consultas auditadas.
- Composer.
- Navegador actualizado: Chrome, Edge o Firefox.
- Acceso administrativo al equipo.

### Requisitos adicionales

- Extensiones PHP habituales para PDO MySQL:
  - `pdo_mysql`
  - `mysqli`
  - `openssl`
  - `mbstring`
- Permisos de escritura sobre las carpetas que almacenan cargas, si se agregan funciones de subida.
- Acceso a Internet para las librerías CDN usadas por los DataTables y otros recursos remotos.

## 4. Instalación en WAMP64

### 4.1 Ubicación del proyecto

En una instalación estándar del equipo debe conservarse la estructura siguiente:

```text
C:\wamp64\www
└── Sistenta_2026
```

La raíz utilizada en el entorno actual está en:

```text
C:\wamp64\www
```

El proyecto también puede estar dentro de una subcarpeta de `www`, siempre que `BASE_URL` se ajuste correctamente.

### 4.2 Inicio de servicios

1. Abrir Wampserver.
2. Esperar a que el icono quede en verde.
3. Iniciar Apache.
4. Iniciar MySQL.
5. Verificar PHP desde el menú de Wampserver.

### 4.3 Dependencias de Composer

Desde PowerShell, en la raíz del proyecto:

```powershell
composer install
```

Si Composer no está disponible globalmente, ejecutar la ruta correspondiente al ejecutable instalado o instalar Composer como requisito previo.

El archivo `composer.json` incluye:

- vlucas/phpdotenv
- PHPMailer
- TCPDF
- PhpSpreadsheet

### 4.4 Base de datos

La configuración predeterminada espera una base llamada `tienda_virtual`.

Si la base ya existe, verificarla desde phpMyAdmin o la consola:

```sql
SHOW DATABASES;
USE tienda_virtual;
SHOW TABLES;
```

Las tablas identificadas por el esquema del proyecto son:

- `categorias`
- `productos`
- `ventas`
- `detalle_ventas`
- `usuarios`
- `direcciones_usuario`
- `imagenes_producto`
- `roles`
- `permisos`
- `rol_permisos`
- `sesiones`

Si no existe un archivo `.sql` de instalación en el repositorio, usar el respaldo existente o el documento `CONSULTAS GROD_AUDITADAS.sql` solo como referencia de estructura y operaciones. Antes de importar cambios, crear siempre una copia de seguridad.

Importación desde MySQL:

```powershell
mysql -u root -p tienda_virtual < "C:\ruta\tienda_virtual.sql"
```

### 4.5 Configuración

Editar `config/config.php`.

```php
const BASE_URL = 'http://localhost';
const DB_HOST = 'localhost';
const DB_NAME = 'tienda_virtual';
const DB_USER = 'root';
const DB_PASS = '';
```

Ajustar los valores según el servidor:

| Constante | Uso |
|---|---|
| `BASE_URL` | URL pública base sin barra final. |
| `DB_HOST` | Servidor de MySQL. |
| `DB_NAME` | Nombre de la base de datos. |
| `DB_USER` | Usuario autorizado para consultar y escribir. |
| `DB_PASS` | Contraseña del usuario MySQL. |

Si el proyecto se publica en una subcarpeta:

```php
const BASE_URL = 'http://localhost/Sistenta_2026';
```

La contraseña de MySQL no debe quedar vacía en producción ni almacenarse en un entorno público.

### 4.6 Rewrite de Apache

Debe existir:

- `.htaccess` en la raíz del proyecto.
- `public/.htaccess` en la carpeta pública.
- `mod_rewrite` habilitado.

La configuración pública redirige las rutas inexistentes hacia `public/index.php?url=...`.

Si aparece 404 o la ruta no se resuelve:

1. Verificar que `mod_rewrite` esté activo.
2. Reiniciar Apache.
3. Verificar que `AllowOverride All` esté habilitado en Apache.
4. Confirmar que la URL corresponde a la carpeta correcta.

### 4.7 Prueba inicial

Abrir:

```text
http://localhost/
```

El sistema debe redirigir a:

```text
http://localhost/tienda
```

Para iniciar administración:

```text
http://localhost/login
```

## 5. Acceso y roles

### 5.1 Inicio de sesión

En la pantalla de acceso se solicita:

- Correo electrónico.
- Contraseña.

El sistema busca al usuario activo con el correo indicado y verifica la contraseña usando `password_verify()`.

Durante el inicio exitoso:

- Se crea un registro en la tabla `sesiones`.
- Se guarda el identificador de sesión en PHP.
- Se registra el usuario y su rol.
- El usuario administrador se redirige a `/admin`.
- El usuario con rol cliente se redirige a `/tienda`.

El correo debe coincidir exactamente con el registrado en la base de datos.

### 5.2 Roles conocidos

| Rol ID | Uso |
|---|---|
| `1` | Administrador |
| `2` | Cliente o usuario de tienda |

La autorización del panel administrativo se valida con `Core\Auth::esAdmin()`, que compara el rol actual con el valor `1`.

### 5.3 Contraseña inicial

Al registrar un usuario desde el panel, la contraseña inicial debe tener como mínimo 8 caracteres.

El sistema almacena la contraseña cifrada con `password_hash()` y no guarda texto plano.

Recomendación operativa:

1. Crear la cuenta.
2. Entregar una contraseña temporal por un canal seguro.
3. Solicitar que el usuario cambie la contraseña en el primer acceso.
4. No enviar contraseñas por correo ni por canales generales.

### 5.4 Cierre de sesión

Acciones disponibles:

- Seleccionar el menú del usuario.
- Elegir `Cerrar sesión`.
- También puede accederse a `/logout`.

Al cerrar sesión se desactiva el registro correspondiente en `sesiones`, se eliminan las variables de sesión y se destruye la sesión PHP.

## 6. Panel de administración

El panel administrativo está disponible en:

```text
/admin
```

El menú administrativo incluye:

- Inicio.
- Vista de tienda.
- Ventas.
- Usuarios.
- Categorías.
- Productos.

Las rutas administrativas requieren un usuario autenticado y activo. Las acciones administrativas además verifican que el rol sea administrador.

## 7. Gestión de usuarios

Ruta:

```text
/admin/usuarios
```

### 7.1 Consultar usuarios

La tabla muestra:

- Número de registro.
- Nombre completo.
- Correo electrónico.
- Teléfono.
- Rol.
- Fecha de registro.
- Estado.
- Acciones.

No se muestra la contraseña ni el hash almacenado.

### 7.2 Registrar un usuario

1. Entrar a `Usuarios`.
2. Seleccionar `+ Nuevo Usuario`.
3. Completar los campos obligatorios:
   - Nombre.
   - Apellidos.
   - Correo electrónico.
   - Rol.
   - Contraseña inicial.
4. Completar el teléfono si corresponde.
5. Seleccionar `Registrar`.

Validaciones:

- Nombre y apellidos son obligatorios.
- El correo debe tener formato válido.
- El rol debe existir en la tabla `roles`.
- La contraseña debe tener al menos 8 caracteres.
- El correo no debe estar registrado previamente.

Si aparece el mensaje de correo duplicado, revisar primero si existe una cuenta existente o desactivada.

### 7.3 Editar un usuario

1. Abrir `Usuarios`.
2. Seleccionar el botón azul de editar.
3. Modificar los datos permitidos.
4. Seleccionar `Actualizar`.

Campos editables:

- Nombre.
- Apellidos.
- Correo.
- Teléfono.
- Rol.
- Estado activo/inactivo.

La edición no cambia directamente la contraseña.

### 7.4 Desactivar o eliminar un usuario

El botón rojo no elimina físicamente al usuario. Ejecuta una desactivación:

- `activo` cambia a `0`.
- Todas las sesiones activas del usuario cambian a `activa = 0`.
- La cuenta deja de poder iniciar sesión.

No se permite desactivar la cuenta propia mientras se tiene una sesión abierta.

Antes de desactivar una cuenta:

- Confirmar el usuario correcto.
- Verificar que no tenga procesos o ventas que deban conservarse.
- Informar al usuario si corresponde.

## 8. Gestión de categorías

Ruta:

```text
/admin/categorias
```

### 8.1 Consultar categorías

La lista utiliza DataTables con carga AJAX desde:

```text
/admin/categorias/datatable
```

La tabla muestra:

- ID correlativo.
- Nombre.
- Descripción.
- Estado.
- Acciones.

### 8.2 Crear una categoría

1. Seleccionar `Nueva Categoría`.
2. Escribir el nombre.
3. Escribir una descripción opcional.
4. Guardar.

El nombre es obligatorio.

Convenciones recomendadas:

- Usar nombres cortos y claros.
- Evitar duplicados.
- Mantener la ortografía uniforme.
- No reutilizar una categoría para conceptos no relacionados.

### 8.3 Editar una categoría

1. Seleccionar el botón de editar.
2. Modificar nombre, descripción o estado.
3. Guardar los cambios.

Una categoría puede cambiarse a `Inactiva` para dejar de estar disponible en nuevos productos sin eliminar datos históricos.

### 8.4 Eliminar una categoría

Una categoría solo puede eliminarse si no tiene productos asociados.

Si existe un producto vinculado:

1. Cambiar el producto a otra categoría.
2. Luego eliminar la categoría.
3. Como alternativa, dejarla inactiva.

## 9. Gestión de productos

Ruta:

```text
/admin/productos
```

### 9.1 Consultar productos

La tabla muestra:

- Número correlativo.
- Categoría.
- Código SKU.
- Nombre.
- Precio de venta.
- Stock actual.
- Acciones.

### 9.2 Crear un producto

1. Entrar a `Productos`.
2. Seleccionar `Nuevo Producto`.
3. Completar:
   - Categoría.
   - Código SKU.
   - Nombre.
   - Descripción.
   - Precio de venta.
   - Stock actual.
4. Seleccionar `Registrar`.

Reglas de validación:

- La categoría debe ser válida.
- Código, nombre y descripción son obligatorios.
- Código máximo: 50 caracteres.
- Nombre máximo: 150 caracteres.
- Descripción máxima según el formulario.
- Precio mínimo: `0`.
- Stock mínimo: `0`.
- Stock debe ser un número entero.

Formato recomendado del SKU:

```text
CAT-0001
```

El SKU debe ser único y fácilmente identificable para evitar confusiones al registrar ventas o hacer inventario.

### 9.3 Editar un producto

1. Abrir el listado.
2. Pulsar el botón azul.
3. Modificar categoría, SKU, nombre, descripción, precio, stock o estado.
4. Seleccionar `Actualizar`.

La categoría seleccionada debe existir y estar activa para nuevas asignaciones.

### 9.4 Cambiar el estado de un producto

Desde la edición puede asignarse:

- `Activo`: disponible para operación.
- `Inactivo`: no disponible, pero conservado en la base.

### 9.5 Eliminar un producto

El sistema impide eliminar el producto si aparece en `detalle_ventas`, es decir, si tiene ventas asociadas.

En ese caso:

- Marcarlo como inactivo.
- Conservar su registro para mantener la integridad de las ventas históricas.

Si no tiene ventas asociadas, puede eliminarse desde el botón rojo de la lista.

## 10. Consulta de ventas

Ruta:

```text
/admin/ventas
```

La pantalla muestra:

- Identificador de venta.
- Fecha de venta.
- Nombre del cliente.
- Método de pago.
- Estado.
- Total de la venta.

La consulta se realiza desde `app/models/Admin/Ventas.php` usando una unión entre `ventas` y `usuarios`.

Esta versión muestra el resumen de ventas. Para consultar detalles por producto se dispone de la tabla `detalle_ventas`, documentada en `CONSULTAS GROD_AUDITADAS.sql`.

## 11. Tienda

Ruta principal:

```text
/tienda
```

La tienda usa el menú `tienda` y permite mostrar una interfaz pública. Algunos enlaces del menú apuntan a rutas aún no implementadas, como:

- `/tienda/categorias`
- `/tienda/ofertas`

Si el usuario tiene rol administrador, desde la tienda puede ingresar a las opciones administrativas disponibles.

Los usuarios clientes pueden usar la ruta `/tienda`; el panel administrativo permanecerá protegido.

## 12. Sesiones y control de acceso

### 12.1 Tiempo de sesión

El sistema registra `fecha_expiracion` al iniciar sesión y controla sesiones activas desde `Core\Auth::validarSesion()`.

La lógica actual establece una revisión de inactividad con base en la configuración de sesión. Ante una sesión inválida o cerrada:

1. Se desactiva la sesión cuando corresponde.
2. Se eliminan las variables actuales.
3. Se redirige al formulario de acceso.

El técnico no debe modificar manualmente registros de `sesiones` salvo para resolver una incidencia documentada.

### 12.2 Bloqueos de seguridad

Las rutas administrativas deben bloquearse si:

- No existe una sesión iniciada.
- El usuario fue desactivado.
- La sesión fue cerrada.
- El rol no es administrador.

Si un usuario activo no puede entrar a una opción administrativa:

1. Revisar su `rol_id`.
2. Confirmar que `activo = 1`.
3. Confirmar que existe el registro en `roles`.
4. Cerrar todas las sesiones abiertas.
5. Intentar nuevamente.

## 13. Copias de seguridad

### 13.1 Antes de cada cambio

Antes de actualizar archivos o ejecutar cambios en la base:

- Crear una copia de seguridad completa de los archivos.
- Exportar la base `tienda_virtual`.
- Anotar fecha, responsable y motivo.
- Detener temporalmente procesos automatizados si existen.

### 13.2 Respaldo de la base de datos

Desde PowerShell:

```powershell
$fecha = Get-Date -Format "yyyyMMdd_HHmmss"
mysqldump -u root -p tienda_virtual > "C:\respaldos\sisventas_$fecha.sql"
```

En WAMP, si `mysqldump` no está en el `PATH`, usar la ruta de binarios de WAMP o PHPMyAdmin.

Desde phpMyAdmin:

1. Seleccionar `tienda_virtual`.
2. Entrar en `Exportar`.
3. Elegir `Personalizado`.
4. Seleccionar todas las tablas.
5. Generar un archivo SQL.
6. Guardarlo fuera de `public/`.

### 13.3 Respaldo de archivos

Crear una copia de, como mínimo:

- `app/`
- `core/`
- `public/`
- `config/`
- `composer.json`
- `composer.lock`
- `.htaccess`
- `public/.htaccess`

No incluir dentro de la carpeta pública:

- Archivos de configuración con contraseñas.
- Copias SQL con datos personales.
- Credenciales de correo o servicios externos.

### 13.4 Restauración

Restaurar una base:

```powershell
mysql -u root -p tienda_virtual < "C:\respaldos\sisventas_FECHA.sql"
```

Si hay una incompatibilidad de estructura:

1. Detener Apache.
2. Crear una base vacía alternativa.
3. Restaurar el respaldo allí.
4. Verificar tablas y registros.
5. Cambiar temporalmente `DB_NAME` en `config/config.php`.
6. Ejecutar pruebas.
7. Cambiar la configuración definitiva.

Nunca restaurar una base sobre el servidor activo sin haber confirmado que contiene el respaldo correcto.

## 14. Monitoreo y registros

### 14.1 Ubicación de errores

El sistema usa `error_log()` en operaciones críticas de usuarios, categorías y productos.

En WAMP, revisar:

- Log de PHP.
- Log de Apache.
- Log de MySQL.
- Consola de red del navegador.

La ubicación exacta depende de la versión de WAMP y de `php.ini`.

### 14.2 Registro de cambios

Para cada modificación técnica registrar:

- Fecha y hora.
- Técnico responsable.
- Archivo o tabla modificada.
- Motivo del cambio.
- Copia de seguridad tomada.
- Resultado de las pruebas.
- Incidencias posteriores.

## 15. Solución de problemas

| Síntoma | Causa probable | Acción |
|---|---|---|
| Página no carga | Apache detenido o URL incorrecta | Iniciar Apache y verificar `BASE_URL`. |
| Error de acceso a la base | Credenciales incorrectas | Revisar `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`. |
| Error `could not find driver` | PDO MySQL no habilitado | Habilitar `pdo_mysql` y reiniciar Apache. |
| HTTP 404 en todas las rutas | Rewrite deshabilitado | Activar `mod_rewrite` y revisar `.htaccess`. |
| Acceso denegado al admin | Sesión inválida o rol distinto de `1` | Revisar sesión, `usuarios.activo` y `usuarios.rol_id`. |
| Mensaje “Credenciales incorrectas” | Correo o contraseña incorrectos | Verificar usuario activo y generar/restablecer contraseña. |
| Usuario desactivado no puede entrar | `activo = 0` | Confirmar el estado antes de reactivarlo. |
| No aparece una categoría en productos | Categoría inactiva | Cambiarla a activa o crear una categoría nueva. |
| No se puede eliminar una categoría | Tiene productos asociados | Cambiar productos de categoría o desactivar la categoría. |
| No se puede eliminar un producto | Tiene ventas asociadas | Conservar el producto y marcarlo como inactivo. |
| Correos de recuperación no llegan | Configuración del correo incompleta | Revisar `app/utils/Mailer.php` y logs del servidor. |
| Error por clase no encontrada | Dependencias o autoload incompletos | Ejecutar `composer install` y verificar `vendor/autoload.php`. |
| Pantalla blanca | Error PHP oculto o archivo faltante | Revisar los logs de Apache/PHP y habilitar temporalmente la depuración. |
| JavaScript o estilos no cargan | CDN no disponible o `BASE_URL` incorrecta | Revisar consola del navegador y recursos locales/remotos. |

### 15.1 Comprobaciones rápidas

PHP:

```powershell
php -v
php -m
```

Autocarga:

```powershell
php test_autoload.php
```

Conexión manual desde phpMyAdmin o consola:

```sql
SELECT 1;
SELECT id, nombre, apellidos, email, rol_id, activo
FROM usuarios
LIMIT 10;
```

Reiniciar Apache desde WAMP después de cambios en:

- `php.ini`.
- Extensiones PHP.
- Rutas de sesión.
- Variables de entorno.

## 16. Procedimientos recomendados

### 16.1 Alta de un usuario

1. Verificar que no exista el correo.
2. Crear el usuario con rol adecuado.
3. Confirmar que fue registrado.
4. Entregar la contraseña temporal por canal seguro.
5. Comprobar el inicio de sesión.
6. Confirmar que el usuario accede solo a las opciones permitidas.

### 16.2 Baja de un usuario

1. Confirmar la identidad.
2. Editar el usuario.
3. Cambiar el estado a `0`.
4. Confirmar que sus sesiones quedan cerradas.
5. Registrar la baja.

### 16.3 Alta de un producto

1. Crear o seleccionar la categoría.
2. Validar que el SKU no exista.
3. Registrar el producto.
4. Revisar nombre, precio y stock.
5. Comprobar que aparezca en el listado.

### 16.4 Corrección de stock

1. Abrir el producto.
2. Verificar el stock físico.
3. Actualizar el valor.
4. Registrar el motivo de ajuste en el historial operativo del establecimiento.
5. Confirmar el cambio.

No borrar ni recrear un producto para corregir stock si tiene ventas asociadas.

### 16.5 Preparación de una actualización

1. Informar al usuario responsable.
2. Crear respaldo de base y archivos.
3. Detener Apache si se reemplazan archivos críticos.
4. Aplicar la actualización.
5. Validar el login.
6. Validar usuarios, categorías, productos y ventas.
7. Reiniciar Apache.
8. Ejecutar pruebas finales.
9. Dejar registro de versión y cambios.

## 17. Seguridad operativa

### Obligaciones mínimas

- Cambiar las contraseñas predeterminadas.
- Usar HTTPS en producción.
- Crear un usuario MySQL específico para SISVENTAS.
- No usar `root` desde la aplicación.
- No mostrar detalles técnicos en el navegador.
- Mantener los archivos fuera de `public/`.
- Mantener Apache, PHP y MySQL actualizados.
- Revisar periódicamente usuarios activos.
- Eliminar o desactivar cuentas que ya no se utilicen.
- Proteger los archivos de respaldos.
- No subir archivos SQL con datos reales a repositorios públicos.

### Buenas prácticas de PHP

- Continuar usando PDO y consultas preparadas.
- No incorporar datos sin validar directamente en consultas SQL.
- Mantener contraseñas con `password_hash()` y `password_verify()`.
- Evitar mostrar mensajes técnicos al usuario final.
- Registrar errores detallados solo en logs.
- Regenerar sesiones después de un inicio exitoso.
- Confirmar permisos en cada acción sensible.

### Límites actuales conocidos

La implementación actual presenta las siguientes áreas que deben ser consideradas por el técnico:

- `config/routes.php` contiene rutas históricas o previstas que no todas están implementadas.
- La tienda pública tiene enlaces de navegación sin controladores correspondientes.
- Algunas vistas hacen referencia a variables históricas de SIGI que no están cargadas en la configuración actual.
- La lógica de stock no se encuentra integrada automáticamente con detalles de venta.
- El sistema actual no contiene un módulo completo de registro de ventas desde el flujo mostrado en este manual.
- Las relaciones de ventas deben manejarse con transacciones para evitar totales o detalles inconsistentes.
- La documentación SQL distingue operaciones CRUD; no sustituye el respaldo completo ni la prueba de integración.

## 18. Rutas implementadas principales

| Ruta | Uso |
|---|---|
| `/login` | Mostrar el formulario de acceso. |
| `/login/acceder` | Procesar las credenciales. |
| `/logout` | Cerrar la sesión activa. |
| `/recuperar` | Solicitar recuperación de contraseña. |
| `/restablecer` | Pantalla para definir una nueva contraseña. |
| `/tienda` | Página principal de la tienda. |
| `/admin` | Panel administrativo. |
| `/admin/usuarios` | Gestión de usuarios. |
| `/admin/usuarios/nuevo` | Formulario de creación de usuarios. |
| `/admin/usuarios/guardar` | Guardar usuario nuevo. |
| `/admin/usuarios/editar/{id}` | Editar usuario existente. |
| `/admin/usuarios/actualizar` | Actualizar usuario. |
| `/admin/usuarios/eliminar` | Desactivar usuario. |
| `/admin/categorias` | Gestión de categorías. |
| `/admin/categorias/datatable` | Datos AJAX de categorías. |
| `/admin/categorias/nuevo` | Formulario de nueva categoría. |
| `/admin/categorias/guardar` | Guardar categoría. |
| `/admin/categorias/editar/{id}` | Editar categoría. |
| `/admin/categorias/actualizar` | Actualizar categoría. |
| `/admin/categorias/eliminar` | Eliminar categoría si no tiene productos. |
| `/admin/productos` | Gestión de productos. |
| `/admin/productos/nuevo` | Formulario de nuevo producto. |
| `/admin/productos/guardar` | Guardar producto. |
| `/admin/productos/editar/{id}` | Editar producto. |
| `/admin/productos/actualizar` | Actualizar producto. |
| `/admin/productos/eliminar/{id}` | Eliminar producto si no tiene ventas asociadas. |
| `/admin/ventas` | Consulta de ventas. |

## 19. Listado de archivos técnicos relacionados

| Archivo | Responsabilidad |
|---|---|
| `public/index.php` | Arranque de la aplicación. |
| `core/App.php` | Lectura de URL y ejecución dinámica. |
| `core/Auth.php` | Login, logout y control de rol/sesión. |
| `core/Controller.php` | Protección de rutas y carga de vistas. |
| `core/Model.php` | Conexión PDO con MySQL. |
| `config/config.php` | Configuración de base y URL. |
| `app/controllers/Auth/LoginController.php` | Procesamiento de autenticación. |
| `app/controllers/Admin/UsuariosController.php` | Operaciones de usuarios. |
| `app/controllers/Admin/CategoriasController.php` | Operaciones de categorías. |
| `app/controllers/Admin/ProductosController.php` | Operaciones de productos. |
| `app/controllers/Admin/VentasController.php` | Consulta de ventas. |
| `app/models/Admin/Usuarios.php` | Persistencia de usuarios y sesiones. |
| `app/models/Admin/Categorias.php` | Persistencia de categorías. |
| `app/models/Admin/productos.php` | Persistencia de productos. |
| `app/models/Admin/Ventas.php` | Consulta de ventas y referencias. |
| `CONSULTAS GROD_AUDITADAS.sql` | Consultas SQL CRUD contrastadas. |
| `CONSULTAS GROD_AUDITADAS.md` | Explicación y ejemplos de operaciones SQL. |

## 20. Verificación técnica antes de entregar

Antes de considerar la instalación finalizada, comprobar:

- [ ] Apache inicia sin errores.
- [ ] MySQL inicia y contiene `tienda_virtual`.
- [ ] Composer instaló las dependencias.
- [ ] `BASE_URL` coincide con la dirección real.
- [ ] La ruta `/tienda` carga correctamente.
- [ ] El login válido redirige a `/admin` para el rol 1.
- [ ] El login válido redirige a `/tienda` para el rol 2.
- [ ] El usuario inactivo no puede iniciar sesión.
- [ ] Un usuario no administrador no puede entrar al panel.
- [ ] Se puede crear, editar y desactivar un usuario.
- [ ] Se puede crear y editar una categoría.
- [ ] Una categoría con productos no puede eliminarse.
- [ ] Se puede crear, editar y desactivar un producto.
- [ ] Un producto con ventas asociadas no puede eliminarse.
- [ ] La consulta de ventas carga sin errores.
- [ ] El cierre de sesión invalida la sesión.
- [ ] La copia de seguridad SQL puede restaurarse en una base de pruebas.
- [ ] Los logs no contienen errores al realizar las pruebas.

## 21. Incidente y escalamiento

Cuando se detecte una falla:

1. Registrar hora y URL afectada.
2. Capturar el mensaje mostrado sin exponer contraseñas.
3. Revisar logs de PHP y Apache.
4. Confirmar si la base de datos responde.
5. Crear una copia antes de corregir datos.
6. Ejecutar una prueba mínima.
7. Documentar la causa y la solución.
8. Escalar al desarrollador si implica:
   - cambios de esquema,
   - modificación de controladores,
   - vulnerabilidad de seguridad,
   - pérdida de datos,
   - integración entre módulos no implementados.
