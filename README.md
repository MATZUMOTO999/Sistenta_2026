# SIGI MVC

Sistema de Gestión Institucional con arquitectura MVC en PHP.

## Requisitos
- PHP 8.2+
- Composer
- Apache (para URLs amigables)

## Instalación
1. Ejecuta `composer install`
2. Configura `config/config.php`
3. Coloca tu proyecto en el directorio del servidor
4. Accede mediante `http://localhost/sigi`

## Recuperación de contraseña

El envío del enlace de recuperación requiere configurar estas variables de entorno para el proceso de Apache/PHP:

- `SISVENTAS_SMTP_HOST`
- `SISVENTAS_SMTP_USERNAME`
- `SISVENTAS_SMTP_PASSWORD`
- `SISVENTAS_SMTP_FROM` (si se omite, se usa el usuario SMTP)
- `SISVENTAS_SMTP_FROM_NAME` (opcional; predeterminado: `SISVENTAS`)
- `SISVENTAS_SMTP_PORT` (opcional; predeterminado: `587`)
- `SISVENTAS_SMTP_ENCRYPTION` (opcional: `tls` predeterminado o `ssl`)

No guardes credenciales SMTP en el repositorio. Reinicia Apache después de cambiar sus variables de entorno. Sin esta configuración, la página de recuperación informa que el envío no está disponible.
