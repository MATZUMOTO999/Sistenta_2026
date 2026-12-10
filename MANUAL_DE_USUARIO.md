# Manual de usuario de SISVENTAS

## 1. Objetivo y alcance

Este manual describe el uso de las funciones de tienda y administración que están presentes en el proyecto: acceso, catálogo, carrito, pedidos, usuarios, categorías, productos y consulta de ventas. Las opciones visibles dependen del rol asignado a cada cuenta.

El pedido se registra como pendiente. El sistema no procesa pagos en línea; el pago se coordina posteriormente.

## 2. Ingreso al sistema

1. Abra la dirección web comunicada por el administrador. En el entorno local configurado actualmente, la dirección base es `http://localhost/`.
2. Escriba el correo y la contraseña de su cuenta y seleccione **Ingresar**.
3. La cuenta debe estar activa. Según el rol, el sistema abre el panel de administración o la tienda.
4. Para salir, abra el menú de usuario y seleccione **Cerrar sesión**.

Si no puede ingresar, verifique el correo y la contraseña. Si el problema continúa, comuníquese con el administrador. No comparta su contraseña.

## 3. Funciones de administración

Las cuentas con rol administrador pueden abrir el panel y gestionar las opciones administrativas disponibles.

### 3.1 Usuarios

1. Abra **Usuarios** y seleccione **Nuevo usuario**.
2. Complete nombres, apellidos, correo, teléfono, rol y contraseña; guarde el formulario.
3. Para modificar una cuenta, seleccione **Editar**, actualice los datos y guarde.
4. Para retirar el acceso, use la acción de desactivación. La cuenta del administrador conectado no se puede desactivar desde su propia sesión.

Use un correo válido y asigne únicamente el rol que la persona necesita. Al crear usuarios, la contraseña debe tener al menos 8 caracteres.

### 3.2 Categorías

1. Abra **Categorías** y seleccione **Nueva categoría**.
2. Ingrese los datos solicitados y guarde.
3. Use las acciones de edición o eliminación desde el listado cuando corresponda.

### 3.3 Productos

1. Abra **Productos** y seleccione **Nuevo producto**.
2. Elija una categoría, ingrese el código SKU, nombre, descripción, precio y stock inicial, y seleccione la imagen del producto si corresponde.
3. Seleccione **Guardar**. Para cambiar datos o disponibilidad, use **Editar**.
4. El sistema impide eliminar un producto que tenga ventas asociadas.

Las imágenes disponibles se toman de `public/img/img.producto`, excepto `inicio.webp` e `inicio44.webp`, que se usan en el carrusel. Revise el precio y el stock antes de guardar. Solo los productos activos, con categoría activa y stock disponible se ofrecen en la tienda.

### 3.4 Ventas

Abra **Ventas** para consultar los pedidos registrados, su fecha, cliente, método de pago, estado y total. Esta pantalla es de consulta; el pago se coordina fuera del sistema.

## 4. Funciones de tienda

### 4.1 Explorar productos y armar un carrito

1. Abra **Tienda** para ver los productos disponibles, precio y stock.
2. Seleccione **Agregar al carrito** en el producto deseado.
3. Abra **Carrito** para revisar productos, cantidades y total.
4. Cambie una cantidad con **Actualizar** o retire un producto con **Quitar**.
5. Si un producto dejó de estar disponible o no hay stock suficiente, ajuste la cantidad o quítelo antes de continuar.

### 4.2 Confirmar un pedido

1. Inicie sesión si todavía no lo ha hecho.
2. Revise que el carrito tenga productos disponibles y que las cantidades sean correctas.
3. Seleccione **Confirmar pedido**.
4. El sistema registra el pedido como pendiente y muestra su número y total. Coordine el pago con la institución.

No se realiza ningún cobro en línea al confirmar el pedido.

### 4.3 Perfil y recuperación de contraseña

- **Mi perfil** permite consultar los datos de la cuenta.
- Si olvidó la contraseña, use **¿Olvidaste tu contraseña?** en la pantalla de ingreso y siga el enlace recibido por correo.
- El enlace de recuperación vence en 30 minutos. La contraseña nueva debe tener al menos 8 caracteres e incluir una mayúscula, un número y un símbolo.
- El mensaje se envía mediante Brevo. Si no recibe el correo, comuníquese con el administrador para verificar la configuración del remitente y del servicio.

## 5. Recomendaciones de uso

- Cierre la sesión al terminar, especialmente en equipos compartidos.
- No comparta sus credenciales ni deje la sesión abierta.
- Informe al administrador si encuentra datos incorrectos, un pedido inesperado o una opción que no funciona.
- Para errores de acceso o permisos, indique la pantalla y el mensaje recibido, pero nunca envíe su contraseña.

