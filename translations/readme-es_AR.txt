=== La Pyme ERP ===

Conectá tu tienda WooCommerce con La Pyme: registrá tus pedidos como ventas y publicá stock y precios desde un solo lugar.

== Description ==

La Pyme es un sistema de gestión para pymes argentinas. Este plugin agrega la página **La Pyme** al menú de WooCommerce, con un botón para conectar tu tienda sin copiar ni pegar claves de API.

Con la tienda conectada podés:

* Registrar los pedidos de WooCommerce como ventas en La Pyme.
* Publicar en tu tienda el stock de los depósitos que elijas.
* Publicar los precios de la lista que elijas.
* Importar tus productos y variaciones a La Pyme.

= Necesitás una cuenta de La Pyme =

El plugin es gratis. La Pyme es un servicio pago y necesitás una cuenta para usarlo. Podés ver los planes en [lapyme.com.ar/precios](https://www.lapyme.com.ar/precios).

= Cómo funciona =

El plugin solo abre la página de conexión de La Pyme. Después, los pedidos, el stock y los precios se sincronizan entre La Pyme y la API REST de WooCommerce. El plugin no guarda claves de API ni otros datos en tu sitio.

== External services ==

Este plugin te conecta con La Pyme (https://www.lapyme.com.ar), un servicio externo de LaPyme, LLC.

**Antes de tocar el botón**, el plugin no envía datos a La Pyme ni carga archivos de servidores externos.

**Al tocar "Conectar con La Pyme"**, tu navegador abre app.lapyme.com.ar con la dirección (URL) de tu tienda, para saber qué tienda querés conectar.

**Después de que confirmás la conexión y aprobás el acceso en WooCommerce**, La Pyme usa la API REST de WooCommerce.

Lee estos datos:

* Productos y variaciones (nombre, descripción, categorías, atributos, imágenes, SKU, precios y stock), para vincularlos o importarlos.
* Pedidos y reembolsos (productos, importes, impuestos, envío, estado, pago y nota del cliente), para registrar las ventas y las devoluciones.
* Clientes de esos pedidos (nombre, email, teléfono, domicilio y documento), para registrar a quién le vendiste.
* El nombre de la tienda, los estados de pedido, los webhooks y el informe de estado del sistema de WooCommerce, para verificar la conexión y configurar la sincronización. El informe incluye datos técnicos de tu sitio, como versiones y plugins. La Pyme solo guarda de ahí el nombre de la tienda.
* Otros datos disponibles en la API REST de WooCommerce, como ajustes y medios de pago, que el equipo de La Pyme puede consultar para dar soporte y diagnosticar problemas. Las contraseñas y claves se ocultan.

Cambia estos datos en tu tienda:

* Stock y precios de tus productos, solo si activás esa sincronización en La Pyme. Al publicar stock, también activa la gestión de inventario de esos productos.
* Webhooks, para que WooCommerce le avise a La Pyme cuando cambia un pedido o un producto.

Para cortar el acceso, desvinculá la cuenta en La Pyme y eliminá la clave en WooCommerce > Ajustes > Avanzado > REST API.

* [Términos y condiciones](https://www.lapyme.com.ar/terminos)
* [Política de privacidad](https://www.lapyme.com.ar/privacidad)

== Installation ==

1. En WordPress, andá a **Plugins > Agregar plugin** y buscá "La Pyme ERP".
2. Instalá y activá el plugin. WooCommerce tiene que estar activo.
3. Andá a **WooCommerce > La Pyme** y tocá **Conectar con La Pyme**.
4. Ingresá a tu cuenta de La Pyme, o creala, y confirmá la tienda y la empresa.
5. Aprobá el acceso en WooCommerce.

Tu tienda tiene que usar `https://` y enlaces permanentes que no sean los simples ni incluyan `index.php`.

== Frequently Asked Questions ==

= ¿Quién puede conectar la tienda? =

En WordPress, un usuario que pueda administrar WooCommerce. En La Pyme, un usuario con permiso para administrar integraciones.

= ¿La Pyme cambia mis precios o mi stock al conectar? =

No. Solo los publica cuando activás **Sincronizar stock** o **Sincronizar precio** en la configuración de la cuenta en La Pyme.

= ¿Qué pasa si desinstalo el plugin? =

La conexión sigue funcionando, porque no depende del plugin. Para cortarla, desvinculá la cuenta en La Pyme.

= ¿Dónde pido ayuda? =

En el [Centro de Ayuda](https://docs.lapyme.com.ar) o por email a hola@lapyme.com.ar.

== Screenshots ==

1. La página de La Pyme en el menú de WooCommerce, con los datos que lee y cambia.

== Changelog ==

= 1.0.0 =
* Primera versión.
