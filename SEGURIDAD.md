# Seguridad de SISVENTAS

## 1. Propósito y alcance

Este documento define controles operativos y recomendaciones para proteger las cuentas, los pedidos y la información administrada por SISVENTAS. No es una certificación ni una auditoría exhaustiva.

## 2. Controles observados en el código

La revisión de los componentes de autenticación, carrito y recuperación de contraseña confirma que:

- El inicio de sesión verifica contraseñas mediante `password_verify`; la creación de usuarios observada guarda contraseñas con `password_hash`.
- El identificador de sesión se regenera al iniciar sesión.
- Las sesiones se validan contra el registro activo y se invalidan al cerrar sesión; al cambiar una contraseña de recuperación se cierran las sesiones activas de esa cuenta.
- Las solicitudes del carrito y los formularios de recuperación de contraseña usan tokens CSRF.
- Se valida información de entrada en operaciones de carrito y en formularios de usuarios y productos.
- Hay consultas preparadas en los procesos de autenticación revisados.
- El selector de imágenes de producto usa archivos WebP locales permitidos y no acepta rutas arbitrarias del formulario.

Estos controles corresponden a rutas concretas revisadas; no demuestran que todos los controladores y formularios tengan las mismas protecciones.

## 3. Acciones obligatorias antes de producción

1. **Proteger la configuración:** no mantener credenciales de base de datos ni claves de API de Brevo en archivos versionados. Usar variables de entorno o un mecanismo de configuración fuera del repositorio. Rotar cualquier credencial que ya se haya expuesto.
2. **Usar una cuenta de base de datos de mínimo privilegio:** no desplegar con una cuenta administrativa ni con credenciales vacías. Limitar acceso de red y permisos a lo que la aplicación necesita.
3. **Habilitar HTTPS:** usar un certificado válido y configurar cookies de sesión con `Secure`, `HttpOnly` y `SameSite` según la arquitectura del sitio.
4. **Verificar TLS de integraciones:** la configuración revisada tiene desactivada la verificación SSL para integraciones. Habilitarla y comprobar certificados antes de conectar el sistema a servicios reales.
5. **Revisar URL y entorno:** sustituir la URL local por la URL HTTPS de producción; desactivar errores detallados y páginas de diagnóstico públicas.
6. **Auditar autorización y CSRF:** comprobar que todos los controladores y acciones de escritura exigen el rol correcto y que cada formulario que modifica datos valida un token CSRF en el servidor.
7. **Revisar consultas y salida HTML:** usar consultas preparadas para valores SQL y escapar todo dato no confiable al mostrarlo en HTML.
8. **Proteger archivos y registros:** restringir permisos de configuración, copias de seguridad y logs; no registrar contraseñas, tokens de recuperación ni secretos.
9. **Actualizar dependencias:** revisar Composer y las bibliotecas del frontend; aplicar actualizaciones verificadas y probarlas antes del despliegue.

No publicar el sistema en Internet hasta completar y verificar estas acciones con la persona responsable de infraestructura.

## 4. Cuentas y operación diaria

- Entregar una cuenta individual a cada persona; no reutilizar cuentas compartidas.
- Asignar el menor nivel de acceso necesario y retirar o desactivar las cuentas que ya no se utilicen.
- Usar contraseñas únicas, largas y no compartidas. Cambiarlas si se sospecha que fueron expuestas.
- Cerrar sesión en equipos compartidos y bloquear el equipo al ausentarse.
- Usar datos ficticios para pruebas y limitar la información personal almacenada a la necesaria.
- Confirmar periódicamente que las cuentas activas y sus roles siguen siendo necesarios.

## 5. Copias de seguridad y recuperación

- Programar copias de seguridad de la base de datos y de los archivos necesarios para la operación.
- Restringir el acceso a las copias y almacenarlas separadas del servidor de producción.
- Cifrar las copias cuando el medio o la ubicación puedan ser accesibles por terceros.
- Definir responsables y plazos de conservación según las políticas de la institución.
- Probar periódicamente la restauración en un entorno separado; una copia no verificada no garantiza recuperación.

## 6. Respuesta a incidentes

Ante una cuenta comprometida, exposición de datos, actividad inusual o pérdida de información:

1. Informar inmediatamente al administrador técnico y registrar hora, sistema afectado y síntomas observados.
2. Contener el incidente: restringir el acceso afectado y desactivar cuentas comprometidas cuando sea necesario.
3. Cambiar o revocar credenciales y tokens expuestos; no copiar secretos en tickets o chats.
4. Preservar los logs relevantes con acceso restringido y evitar alterar evidencia.
5. Restaurar servicios desde copias verificadas solo después de corregir la causa conocida.
6. Documentar el impacto, las acciones realizadas y las medidas preventivas pendientes.

## 7. Lista de verificación del despliegue

- [ ] Configuración de producción fuera del repositorio y sin credenciales de desarrollo.
- [ ] Clave API de Brevo y remitente verificado configurados en el entorno del servidor.
- [ ] Cuenta de base de datos con mínimo privilegio y contraseña segura.
- [ ] HTTPS activo y cookies de sesión protegidas.
- [ ] Verificación de certificados TLS activa en integraciones.
- [ ] Roles y autorización revisados para todas las rutas de escritura.
- [ ] Protección CSRF verificada en formularios de cambio.
- [ ] Mensajes de error y logs no exponen datos sensibles.
- [ ] Copias de seguridad restringidas y restauración probada.
- [ ] Dependencias y versiones de PHP revisadas y actualizadas.

## 8. Responsables

La institución debe designar a una persona responsable de la aplicación y otra de infraestructura. Antes de cada despliegue, ambas deben revisar esta lista, conservar evidencia de las verificaciones y registrar las excepciones con su responsable y fecha de resolución.

