# My Sweet Love 5.0 en PrestaShop

La portada, las fichas y el carrito se ejecutan en el tema hijo `mysweetlove` de Hummingbird. El servidor de pruebas utiliza PrestaShop 9.1.3. La publicación requiere actualizar a la vez el tema y los módulos `regalos` y `regalosenvios`, y limpiar la caché de producción de PrestaShop como usuario web.

## Recorrido actual

1. En la portada, el código postal consulta las fechas de `regalosenvios`. La elección se conserva en la pestaña hasta llegar al carrito. Las tres referencias de prueba y sus precios proceden del catálogo. La cuarta tarjeta propone añadir una foto a la primera caja.
2. En la ficha se añade la caja sin escribir todavía el mensaje. El controlador `regalos/caja` crea una personalización de PrestaShop por cada alta. Las unidades de una misma línea comparten tarjeta. Para escribir mensajes distintos hay que añadir las cajas por separado.
3. En el carrito se guardan la firma, la dedicatoria y la foto opcional en la personalización nativa. Se cobra el suplemento por unidad al adjuntar la foto. El servidor comprueba la pertenencia al carrito y exige los textos antes de pasar al pedido.
4. La dirección del destinatario, los teléfonos y la franja se conservan temporalmente en `sessionStorage` por carrito para proponerlos en el proceso de compra de la misma pestaña. Una dirección existente se revisa en PrestaShop. El transportista programado confirma la fecha. La franja es una preferencia que se añade a las observaciones junto al teléfono del remitente. El importe del carrito es orientativo hasta confirmar el envío.
5. PrestaShop conserva el registro como invitado, el transporte y el pago. Los mensajes de la portada y las condiciones logísticas son de prueba.

## Comprobación antes de publicar

Prueba una caja sin firma y comprueba que no se puede finalizar. Añade dos cajas iguales por separado, escribe mensajes distintos y sube una foto a una sola. Guarda, recarga y comprueba ambos mensajes y el suplemento. Quita la imagen y comprueba el subtotal. Revisa una dirección de entrega nueva y la fecha elegida en el paso de transporte. En pruebas, detente antes de pagar.

---

# Referencia histórica de la versión 3.0

Primera entrega local del tema hijo `mysweetlove` sobre Hummingbird 2.0.0, en PrestaShop 9.1.3. Abre [la tienda local](http://127.0.0.1:8081/). El servidor de pruebas se gestiona por separado.

## Qué hace cada archivo

- `compose.override.yaml` conecta esta carpeta con `/var/www/html/themes/mysweetlove` en el contenedor. Compose lo lee automáticamente al ejecutarse sin argumentos `-f` desde la raíz de la tienda. Si se usan archivos explícitos para el servidor, este montaje local queda fuera.
- `themes/mysweetlove/config/theme.yml` declara el padre con `parent: hummingbird`. La opción `use_parent_assets: true` conserva los estilos y programas de Hummingbird. [Documentación de PrestaShop sobre temas hijos](https://devdocs.prestashop-project.org/9/themes/reference/template-inheritance/parent-child-feature/).
- `templates/_partials/header.tpl` define la cabecera de My Sweet Love 2.0 y utiliza el módulo de carrito de PrestaShop. `helpers.tpl` dibuja el logo y conserva el enlace de vuelta al inicio.
- `templates/index.tpl` monta la portada. El bloque `hook_home` muestra el módulo de ventas o, si no devuelve contenido, el de destacados. Para añadir otros módulos a esta zona habrá que incorporarlos en ese bloque. Los demás módulos siguen instalados.
- `templates/_partials/home/caja.tpl` dibuja las tarjetas de la portada según la referencia de cada producto. Mantiene el nombre, precio y enlace de cada ficha. Al cargar las fotos definitivas en el catálogo, retira esta sustitución para heredar de nuevo las imágenes de PrestaShop.
- `assets/css/mysweetlove.css` controla la presentación. `assets/css/portada.css` se carga únicamente en inicio y `assets/js/guide.js` gestiona el comprobador. Las opciones de personalización se completan en la ficha del producto.
- `assets/cache/` se genera automáticamente. No se edita ni se guarda en Git.

## Cómo probar un cambio

Abre PowerShell en `tienda-regalos-romanticos`. Si los contenedores están detenidos, ejecuta `docker compose start`. Con `docker compose ps` puedes comprobar los servicios. El puerto local de la tienda es el 8081 y el de Mailpit es el 8025.

Para una prueba de tipografía, cambia el tamaño de `#msl-title` en `assets/css/portada.css` y recarga el navegador. Si todavía aparece el diseño anterior, limpia la caché en el panel de PrestaShop. Para cambios de plantilla también puedes ejecutar desde la raíz local lo siguiente.

```powershell
docker compose exec -T --user www-data prestashop php bin/console cache:clear --env=prod --no-warmup
```

El argumento `--env=prod` elige la configuración interna de Symfony. El comando se ejecuta en el contenedor local de Docker Desktop.

En las pruebas, el CSS combinado de `themes/mysweetlove/assets/cache/` seguía mostrando la versión anterior después de vaciar la caché de Symfony. Si ocurre, usa la opción de vaciar caché en el panel o mueve el archivo generado `theme-*.css` de esa carpeta a una copia local. PrestaShop lo regenera al visitar la portada. Haz una recarga completa con Ctrl + F5.

## Activación y vuelta atrás

En esta instalación el tema ya está activo. Al cambiar los archivos de montaje por primera vez se usa `docker compose up -d --no-deps --pull never prestashop` para recrear solo el servicio web con el mismo volumen de datos. Para comprobar el destino, usa `docker context show` y `docker compose ps`. El contexto de este equipo es `desktop-linux` y el proyecto es `regalos-lab`.

Para volver a Hummingbird en el laboratorio, con la tienda arrancada y una copia de seguridad reciente, utiliza el comando nativo y verifica después el escaparate y los módulos.

```powershell
docker compose exec -T --user www-data prestashop php bin/console prestashop:theme:enable hummingbird --env=prod --no-interaction
```

Para volver al diseño propio se usa el mismo comando sustituyendo `hummingbird` por `mysweetlove`. La activación puede volver a aplicar ajustes de módulos. No retires la carpeta del tema mientras esté activo.

## Cómo funciona la cabecera de la 3.0

**Plantillas.** PrestaShop procesa los archivos Smarty del tema hijo y entrega HTML al navegador. Dentro de `templates/_partials/`, `header.tpl` dibuja la franja, el logo y los controles. `msl-categories.tpl` comparte las cinco entradas entre el desplegable y el panel móvil. `msl-dialogs.tpl` obtiene las cajas del módulo de destacados y dibuja los paneles de ayuda, búsqueda y favoritos.

**Estilos.** `assets/css/header.css` mantiene el centro de los enlaces en el centro de la pantalla aunque el logo sea más ancho que el grupo de iconos. En 1280 px se reservan 50 px a cada lado, con una franja de 46 px y una fila de 92 px. Por debajo de 750 px se cambia a una cuadrícula de cinco columnas. En 390 px la franja ocupa 28 px y la fila 62 px. La tipografía de la cabecera es DM Sans regular. `head.tpl` carga estos estilos y `assets/js/header.js`.

**Controles.** «Top ventas» lleva a la sección de inicio. El menú «Categorías» se abre con clic, puntero o teclado. Escape lo cierra. El botón «¿Cómo comprar?» muestra los pasos. «Mi cuenta» y «Contacto» siguen disponibles dentro de los paneles. El carrito usa el enlace, el contador y la actualización de `ps_shoppingcart`. Para modificar solo su icono consulta `modules/ps_shoppingcart/ps_shoppingcart.tpl` dentro del tema.

**Búsqueda.** La lupa envía el término a PrestaShop. En el laboratorio los tres productos estaban sin indexar. Se ejecutó `Search::indexation(false)` para incorporar los pendientes al índice local. Si un nuevo producto no sale en una búsqueda, comprueba su visibilidad y si está indexado antes de cambiar el diseño.

**Datos de ensayo.** PrestaShop solo tiene la categoría «Cajas de regalo» además de las categorías de sistema. Para simular la navegación por ocasión, `groups` en `header.js` agrupa temporalmente las referencias RGL-LAB-01, 02 y 03. «Cajas con foto» muestra las tres cajas personalizables. Las cajas y los precios proceden de PrestaShop. Antes de ampliar el catálogo, conectar los grupos con categorías definitivas. El módulo de listas de deseos está inactivo. Los favoritos guardan identificadores de producto en el navegador, sin sincronización con la cuenta del cliente.

## Portada y código postal

1. Abre `themes/mysweetlove/templates/index.tpl`. El bloque `page_content_top` integra la consulta de entrega junto al titular sobre la foto. En móvil se coloca debajo de la imagen. A continuación viene el selector de destinatarios y, después, las dos filas de productos.
2. En `assets/css/portada.css`, busca `.msl-hero`. A partir de 750 px la portada mide 420 px de alto con la foto de fondo. En pantallas más pequeñas la foto se encuadra hacia la derecha y el texto se sitúa debajo. Las fuentes y la imagen se sirven desde el propio tema.
3. En `assets/js/guide.js` el formulario conserva los ceros iniciales, valida las cinco cifras y consulta la tienda mediante POST sin recargar la página. Si se edita el código, se cancela la consulta anterior. El resultado se anuncia mediante una región de estado.
4. En `modules/regalosenvios/controllers/front/cobertura.php` el módulo traduce el prefijo provincial al código de provincia de PrestaShop. Comprueba el país, la provincia y los transportistas de prueba de su zona para el grupo del visitante. No guarda la dirección ni cambia el carrito.
5. Prueba en la portada `08001` (Barcelona), `01001` (Álava), `07001` (fuera de la simulación) y `123` (formato incorrecto). En las herramientas del navegador, abre Red y busca `cobertura` para ver la respuesta JSON.

El alcance peninsular de la maqueta se conserva en `OUTSIDE_DEMO`. Es una simulación independiente de las reglas de compra. Esta tienda local agrupa todas las provincias en una zona. La comprobación no valida si existe el código completo ni comprueba condiciones de dirección, precio, peso o fecha. Para producción, acordar cobertura con los transportistas y aplicar las mismas reglas en la compra y en el comprobador.

## Cómo editar el resto de la página de inicio

La composición está en `themes/mysweetlove/templates/index.tpl`. El bloque `hook_home` incluye las secciones después del comprobador. El bloque `footer` se sustituye únicamente en inicio. Las demás páginas mantienen el pie de Hummingbird.

En `themes/mysweetlove/templates/_partials/home/` encontrarás estas piezas.

| Plantilla | Qué controla |
| --- | --- |
| `ventas.tpl` | Muestra dos superventas y recurre a los destacados cuando no hay ventas. «Ver todas» baja hasta la colección de cuatro tarjetas, que usa el módulo de destacados. |
| `tarjetas.tpl` y `caja.tpl` | Presentan las cajas del catálogo y la variante con foto. |
| `destino.tpl` | Ocho botones con sus iconos y el enlace para elegir regalo. |
| `ideas.tpl` | Banners de foto y cumpleaños que abren el selector de la cabecera. |
| `mensajes.tpl` | Carrusel de seis mensajes y estrellas de ejemplo. |
| `pie.tpl` | Logotipo, enlaces, descripción y suscripción de demostración. |

En `assets/css/inicio.css` se ajustan las secciones del cuerpo y en `assets/css/pie.css` el pie. `assets/js/inicio.js` permite desplazar las cajas y los mensajes y elegir un destinatario. La selección es visual y solo dura mientras se permanece en la portada.

## Qué procede de PrestaShop

Cada enlace y precio base viene del catálogo. Las descripciones breves y las imágenes de las tres referencias de ensayo proceden del prototipo. Si está la caja RGL-LAB-01 y el módulo de regalos aporta el suplemento, también se muestra su presentación con foto. En inicio, el módulo `regalos` facilita a la plantilla el suplemento de foto que utiliza el carrito. Con los importes de ensayo, 19,90 € más 3,50 € dan 23,40 €. La foto se aporta en la ficha. La cuarta tarjeta no crea un artículo ni añade una personalización al carrito. Al pasar a producción habrá que revisar los impuestos y condiciones comerciales.

## Alcance

La suscripción está desactivada y los mensajes son de ejemplo. Las fichas, el proceso de compra, los pagos y la integración definitiva con transportistas se revisarán por separado.
