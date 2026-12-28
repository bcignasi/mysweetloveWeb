# Prototipos de My Sweet Love

## Carrito 01

[Ver el carrito en el servidor de pruebas](https://loveme-staging.nolo.be/prototipos/carrito-01/). Se accede con la misma autenticación que la tienda.

Esta versión permite probar cantidades, código postal, día, franja, datos de entrega y dedicatorias. Utiliza datos ficticios. El botón final muestra un resumen local. No se envían formularios ni se crean pedidos, pagos o carritos en PrestaShop. Al recargar se reinicia la prueba. La foto queda para otra iteración.

El ejemplo utiliza 250 caracteres por mensaje, importes de prueba y un calendario que reproduce las reglas provisionales del laboratorio. El catálogo y las franjas no están sincronizados con la tienda.

### Publicación

La carpeta `carrito-01` contiene el HTML, las fuentes y las imágenes que se sirven juntas. Se publica en `/var/www/html/prototipos/carrito-01/` del volumen de PrestaShop de pruebas. Para reproducir la publicación, extrae solo esa carpeta de la revisión elegida y copia su contenido en ese directorio. No necesita compilación, cambios en Caddy ni modificaciones del tema.

Comprueba que la URL sin autenticar pide acceso, que se cargan el HTML y los cuatro recursos al entrar, y que siguen disponibles la portada y el carrito de la tienda. Para retirar la vista previa basta con mover esa carpeta fuera de la raíz web.
