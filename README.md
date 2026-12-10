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

El envío del enlace de recuperación utiliza la API transaccional de Brevo. Configura estas variables de entorno para el proceso de Apache/PHP:

- `SISVENTAS_BREVO_API_KEY` (clave privada de API de Brevo)
- `SISVENTAS_MAIL_FROM` (dirección remitente verificada en Brevo)
- `SISVENTAS_MAIL_FROM_NAME` (opcional; predeterminado: `SISVENTAS`)
- `SISVENTAS_BASE_URL` (opcional; dirección pública de la aplicación, por ejemplo `https://sitioweb.example`; predeterminado local: `http://localhost`)

No guardes la clave API en el repositorio ni la compartas por chat. En Brevo, verifica el remitente y habilita el envío de correos transaccionales. Reinicia Apache después de configurar las variables. En producción, `SISVENTAS_BASE_URL` debe ser la dirección HTTPS accesible desde el correo; `localhost` solo funciona desde la computadora donde se ejecuta la aplicación. Sin la configuración de Brevo, la página de recuperación informa que el envío no está disponible.

## Imágenes de productos

Las imágenes para las tarjetas de la tienda se asignan desde los formularios de administración de productos y se guardan en la tabla `imagenes_producto`. El selector lee archivos `.webp` de `public/img/img.producto`, excluyendo `inicio.webp` e `inicio44.webp`, que se reservan para el carrusel.

## Ofertas

Antes de usar `/tienda/ofertas`, ejecuta una vez `database/migrations/20261210_add_product_offer_price.sql` en la base de datos. En administración, el precio de oferta es opcional y debe ser menor que el precio normal; déjalo vacío para quitarla. El precio promocional también se aplica al carrito y las ventas nuevas, mientras que el precio normal y el historial de ventas se conservan.

## Documentación

- [Manual de usuario](./MANUAL_DE_USUARIO.md)
- [Plan de capacitación](./PLAN_DE_CAPACITACION.md)
- [Seguridad](./SEGURIDAD.md)
