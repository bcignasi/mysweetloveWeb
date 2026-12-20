# Tienda de regalos románticos — Contexto compartido para Claude y Codex

**Actualizado el 20 de diciembre de 2026.** Fases 1 a 6 completadas en el laboratorio Docker, incluida la compra con y sin fotografía, calendario, pagos de tarjeta en Stripe test, gestión del pedido, inventario concurrente y persistencia de datos después de reiniciar. Versiones propias instaladas: `regalos` 0.2.5 y `regalosenvios` 0.2.1. Stripe oficial 3.7.5. Próxima fase, infraestructura y configuración de producción. Nombre comercial pendiente.

Este documento reúne las decisiones, referencias y objetivos acordados para que ambas IA puedan continuar el mismo proyecto. El laboratorio local dispone de tres productos ficticios, registro de clientes, direcciones separadas de entrega y facturación, carrito, campos nativos de personalización y dos modalidades de envío de prueba. Los módulos propios `regalos` y `regalosenvios` gestionan el suplemento de fotografía, el calendario y las comprobaciones adicionales de checkout, pagos e inventario. Se ha completado y comprobado el circuito de compra con el conector Stripe 3.7.5 en modo test. El catálogo real, la infraestructura comercial y el diseño definitivo siguen pendientes.

## 1. Objetivo del negocio y prioridades

Construir una tienda online de regalos románticos, especialmente para parejas, basada en cajas de golosinas, chocolates y regalos personalizables. La tienda debe permitir comprar una caja, añadir una dedicatoria y opcionalmente una fotografía, elegir la entrega, pagar y enviar el regalo al destinatario.

El propietario del proyecto quiere aprender a montar y gestionar una tienda online completa. Su principal incógnita es la parte técnica y comercial, desde el registro de clientes hasta los pedidos reales, el pago y los envíos. El diseño visual tiene una dirección clara, pero su desarrollo se abordará más adelante.

**Prioridad acordada. Construir primero una tienda técnica real en un entorno de pruebas, con una interfaz básica y dos o tres productos ficticios.** Debe servir como base para la tienda futura. La identidad visual y las animaciones se incorporarán una vez validado el circuito comercial.

El mock debe tener persistencia, un back-office real y un recorrido de compra funcional. Los proveedores externos se usarán en modo de pruebas o se simularán cuando todavía falte el contrato comercial.

## 2. Referencias de producto y diseño

### Sweet Messages — Referencia funcional

[mysweetmessages.com/es/](https://mysweetmessages.com/es/) es la referencia del negocio y del recorrido de compra. Vende cajas con golosinas, chocolates y accesorios para diferentes ocasiones. Nuestro enfoque inicial se especializa en regalos románticos.

El análisis público de Claude y dos detectores de tecnologías coinciden en que la tienda utiliza PrestaShop. El informe de Claude encontró señales de la rama 1.6, un tema propio y un checkout personalizado. La versión exacta y la configuración interna de sus módulos siguen sin verificar, ya que el análisis se realizó desde páginas públicas.

El informe contabilizó 53 productos y 35 categorías públicas en diciembre de 2026. Son referencias para entender la estructura. Nuestro laboratorio tendrá únicamente dos o tres productos.

Documentación disponible localmente en la carpeta `referencias/`, excluida del repositorio público:

- Informe de estructura de Claude (`INFORME-ESTRUCTURA.md`).
- Informe de estructura de Claude (`informe-estructura.html`).
- Inventario de URLs (`inventario-urls.csv`).

El objetivo es reproducir las capacidades comerciales relevantes mediante funcionalidades propias y una identidad visual original.

### Vídeo de la granja — Referencia de animación

Vídeo original compartido por el usuario (`referencias/referencia-animacion-huevos.mp4`, 23 segundos, disponible localmente).

En la referencia visual, una gallina introduce la página. Después, durante el desplazamiento, los huevos se trasladan hacia las cajas. Entre los segundos 14 y 16 se aprecia especialmente cómo los productos caen en los cartones y desembocan en el catálogo, con sus precios y acciones de compra.

La futura versión de nuestra web tendrá una caja de regalo abierta en la que caerán golosinas y chocolates, mostrando después los packs disponibles. Se busca una caída natural, con profundidad, rotaciones y pequeños rebotes. La caja y el producto tendrán el papel protagonista. Una mascota o equivalente a la gallina es una posibilidad secundaria y está por decidir.

Se desarrollará con enfoque **mobile first**. El usuario facilitará fotografías y dimensiones de las cajas y los dulces para lograr modelos fieles cuando llegue la fase visual. Se podrá estudiar una implementación con imágenes en capas o modelos 3D según el resultado y el rendimiento.

La captura de referencia local de rendimiento móvil (`referencias/referencia-rendimiento-movil.jpg`) muestra una medición de PageSpeed con 100 puntos de rendimiento. Se toma como referencia de ambición para el diseño, sin asumir que nuestra web alcanzará automáticamente esa puntuación.

## 3. Recorrido de compra observado

El usuario probó el proceso de Sweet Messages y compartió 14 capturas. Las siguientes son las acciones funcionales observadas, en orden. Los nombres, precios, descuentos y políticas de la tienda de referencia son ejemplos de su modelo comercial. Los nuestros están pendientes de definición.

| Etapa | Comportamiento observado |
| --- | --- |
| Ficha de producto | Imágenes, descripción, detalles, precio, información de entrega y botón para iniciar la compra. |
| Personalización del mensaje | Solicita el nombre del remitente y una dedicatoria. Los campos se presentan como obligatorios y existe una opción de ideas de mensajes. |
| Personalización con foto | El comprador puede subir una fotografía para el reverso de la tarjeta y se muestra un suplemento de 3,50 €. También puede continuar sin imagen. |
| Registro | Permite iniciar sesión por correo, acceder con Facebook o crear una cuenta. El registro recoge nombre, apellidos, teléfono, correo y contraseña. Marketing y privacidad aparecen como opciones diferenciadas. |
| Datos del destinatario | Nombre, apellidos, teléfono, dirección, código postal, población, país y comentarios de entrega. Hay sugerencias de direcciones de Google. |
| Transporte | Permite elegir un envío económico de 2–4 días laborables por 3,90 € o una fecha en un calendario desde 6,90 €. El calendario muestra fechas disponibles y bloqueadas. Ofrece opciones de franja según el servicio y advierte que no realiza entregas a una hora concreta. |
| Pago | Resumen con productos, personalización, descuento, dirección, modalidad de envío y total. Ofrece pago por tarjeta, PayPal y PayPal a plazos. |
| Confirmación | La última captura llega al resumen anterior al pago. El comportamiento posterior al cobro se validará en nuestro propio laboratorio. |

Ejemplo de referencia observado en las capturas: producto de 21,90 € más 3,90 € de envío estándar, total 25,80 €. El umbral de envío gratuito mostrado era de 45 €. El documento de Claude infiere otro importe de fotografía a partir de los datos HTML. La captura del comprador muestra 3,50 €, y los precios reales de nuestro catálogo están pendientes.

El resumen del carrito muestra el producto, cantidad, precio, opción de foto, remitente y mensaje. Permite editar la dedicatoria, modificar la cantidad, eliminar la línea, usar códigos promocionales y volver a etapas anteriores de la compra.

En nuestro laboratorio se puede comenzar con la personalización y el checkout que proporciona PrestaShop e ir incorporando la lógica específica. Se busca que cada regalo conserve sus propios datos incluso si un comprador añade dos unidades con dedicatorias distintas.

### Capturas seleccionadas

Las tres capturas de referencia se conservan localmente en `referencias/`: ficha de producto, personalización del mensaje y fotografía opcional.

Las restantes capturas del checkout se describen en la tabla anterior. Contienen datos de contacto y dirección introducidos durante la prueba, por lo que se ha evitado copiarlas al repositorio de referencias.

## 4. Infraestructura previa disponible

En una conversación anterior se construyó y probó un laboratorio para otro negocio. Es una base de conocimiento reutilizable y sirve como evidencia de que ya se recorrieron varias etapas de comercio electrónico.

- Hilo de Codex anterior: «mock prestashop».
- Proyecto y configuración Compose anteriores conservados en el entorno de desarrollo local.
- Imágenes de Docker identificadas: `prestashop/prestashop:9.1.3-5.0-classic-8.4-apache` y `mariadb:10.11`.
- La tienda de pruebas utilizaba `http://127.0.0.1:8080/` y volúmenes para MariaDB y PrestaShop.

En ese hilo se documentó la validación del registro, el catálogo, los pedidos, el cálculo de impuestos, los cambios de inventario, Stripe en modo de pruebas, un pago y su reembolso, la reposición de la unidad y la persistencia tras reiniciar Docker. En concreto, quedaron registrados 11 pedidos de prueba y se verificó un reembolso completo del último.

En esta conversación se localizó el archivo Compose anterior. La primera consulta al estado de Docker devolvió un error de permisos. Una comprobación posterior de solo lectura, el 18/12/2026, accedió correctamente al motor y confirmó que Docker Engine 29.9.3 y Docker Compose 5.7.0 están disponibles. Los dos contenedores del laboratorio anterior existen y están detenidos. Su contenido y sus pruebas históricas no se han vuelto a ejecutar.

Para el nuevo negocio se ha acordado crear una instancia independiente, con su propio nombre de proyecto, configuración, puertos y volúmenes. Se reutilizarán los conocimientos y la configuración aplicable del proyecto anterior. Las credenciales, datos históricos y configuraciones comerciales de aquel negocio quedan en su entorno correspondiente.

## 5. Arquitectura técnica propuesta

### Decisiones y estado

| Elemento | Dirección acordada o propuesta |
| --- | --- |
| Motor de comercio electrónico | PrestaShop 9.1.3 en el laboratorio, misma imagen que el trabajo anterior. Evaluar la versión mantenida antes de producción. |
| Base de datos | MariaDB, integrada con PrestaShop. |
| Versión de MariaDB | MariaDB 10.11.18 LTS en el laboratorio, recuperada de la imagen ya contrastada. MariaDB 11.4 LTS sigue siendo una candidata para la actualización futura, después de probar la compatibilidad. |
| Desarrollo local | Docker Compose, con los servicios de la nueva tienda y los volúmenes persistentes propios. |
| Frontend inicial | Tema estándar de PrestaShop, con intervención visual mínima. |
| Frontend definitivo | Tema personalizado, mobile first, basado en las fotos reales y la animación de cajas. |
| Pago | Stripe en modo de pruebas primero y, para el negocio real, cuenta comercial de la empresa. |
| Correo de pruebas | Mailpit, propuesto para recibir correos localmente. |
| Transporte de pruebas | Modalidades y tarifas simuladas. El transportista comercial se decidirá más adelante. |
| Producción | VPS Linux europeo con Docker, inicialmente con PrestaShop y MariaDB en el mismo servidor. |

La documentación oficial de PrestaShop admite MariaDB y MySQL como motores de base de datos. PostgreSQL carece de soporte nativo, por lo que MariaDB es la opción elegida para aprovechar el ecosistema. MariaDB 11.4 cuenta con mantenimiento comunitario hasta mayo de 2029 según el ciclo de soporte consultado en diciembre de 2026. [Requisitos de PrestaShop 9](https://devdocs.prestashop-project.org/9/basics/installation/system-requirements/) · [Ciclo de MariaDB](https://mariadb.org/about/).

Se pretende utilizar el mismo motor y una versión compatible en los entornos local y de producción. Las migraciones y copias de seguridad deberán incluir tanto la base de datos como los archivos de la tienda.

```mermaid
flowchart TD
  Cliente[Cliente] --> PS[PrestaShop]
  Admin[Back-office] --> PS
  PS --> DB[(MariaDB)]
  PS --> Stripe[Stripe en modo de pruebas]
  PS --> Mail[Mailpit]
  PS --> Envio[Transporte simulado]
```

### Uso de funcionalidades estándar

| Capacidad | Enfoque inicial |
| --- | --- |
| Registro, autenticación, recuperación de contraseña y cuenta | Funciones nativas de PrestaShop. La compra como invitado sigue siendo una opción por decidir para el negocio. |
| Catálogo, categorías, precios, impuestos, carrito, descuentos y stock | Funciones nativas. |
| Dedicatoria y remitente | Campos de personalización de producto. |
| Foto opcional con suplemento | Campo de fichero y combinación/atributo o módulo compatible. Verificar que la opción, el archivo y el precio se conservan correctamente. |
| Checkout y pedidos | Circuito estándar validado primero, con síntesis de las personalizaciones y posterior adaptación si se necesita. |
| Fecha de entrega | Módulo compatible o desarrollo propio. Forma parte de las funcionalidades particulares del negocio. |
| Pagos | Módulo de Stripe compatible con la versión elegida. Validar webhooks y transiciones de pedido. |
| Correos | SMTP de pruebas y, después, proveedor transaccional. |
| Envíos y seguimiento | Módulo del transportista cuando se formalice el contrato. |

## 6. Gestión de transporte y calendario

El negocio contratará al transportista, negociará el precio y obtendrá las credenciales de su contrato. También definirá capacidad de preparación, horarios, festivos, destinos y plazos asumibles. Como desarrolladores instalaremos y configuraremos el módulo, integraremos el calendario y verificaremos el flujo logístico.

Correos y Correos Express ofrecen un módulo gratuito compatible con PrestaShop 9 que permite registrar envíos, generar etiquetas imprimibles, solicitar recogidas y consultar el seguimiento. SEUR también anuncia una integración para PrestaShop, pero la página consultada menciona una versión antigua y habrá que confirmar la compatibilidad concreta. [Módulo oficial de Correos](https://www.correos.es/es/es/empresas/ecommerce/agiliza-la-gestion-de-tus-pedidos/prestashop) · [Módulo de SEUR](https://www.seur.com/es/empresas/integracion-con-seur/plugin-prestashop/).

La etiqueta se pega físicamente en la caja y contiene los datos logísticos y el identificador de expedición. El número de seguimiento queda asociado al pedido y el comprador puede recibir un enlace para consultar el envío. El módulo comercial puede automatizar estos pasos, según su configuración.

Para el laboratorio se proponen dos modalidades con importes exclusivamente de prueba:

- Entrega estándar en 2–4 días laborables, por 3,90 €.
- Entrega en fecha seleccionada, por 6,90 €.

El calendario debe poder bloquear fechas no disponibles, rechazar fechas pasadas, mostrar el coste de la opción, conservar la fecha elegida y hacerla visible en el pedido de administración. La promesa de una fecha concreta en producción dependerá del servicio contratado, el destino y el tiempo de preparación.

## 7. Hoja de ruta de desarrollo

La secuencia se ordena según la prioridad del usuario. Se empezará por la infraestructura y la compra funcional, y se acabará con el diseño personalizado y el lanzamiento.

| Fase | Entregable y criterio para considerarla validada |
| --- | --- |
| 1. Infraestructura | Compose independiente con PrestaShop, MariaDB y correo de prueba. Tienda y back-office accesibles. Reiniciar servicios y comprobar persistencia. |
| 2. Tienda básica | Dos o tres productos ficticios (propuesta: golosinas, chocolates y mixta), precios y stock de prueba. Registrar cliente, iniciar sesión, recuperar contraseña, gestionar direcciones y carrito. |
| 3. Personalización | Remitente y dedicatoria guardados en la línea de pedido. Foto opcional con suplemento, visible en el back-office y con fichero recuperable para preparar el regalo. |
| 4. Envíos | Datos separados del comprador y del destinatario, modalidad de entrega, tarifa y fecha. Calendario simulado con reglas explícitas. |
| 5. Pagos | Stripe en modo de pruebas. Pago exitoso, rechazado, interrupción/reintento y reembolso. Conciliación con el pedido y el cambio de stock. |
| 6. Validación integral | Completar de principio a fin una compra con y sin fotografía. Confirmación por correo, pedido visible en back-office, datos persistentes, importes correctos, edición del carrito y casos de stock agotado. |
| 7. Producción | Seleccionar alojamiento, dominio, correo real, Stripe empresarial, transportista, configuración fiscal y legal, copias de seguridad y entorno de validación. |
| 8. Diseño | Desarrollar el tema y animaciones mobile first con las fotos reales; conectar toda la interfaz a las funciones de tienda ya comprobadas. Validar rendimiento y repetir la prueba integral antes de publicar. |

**Primer hito.** Una persona entra como cliente, elige una caja, configura su regalo, comprueba los datos del destinatario y del envío, paga con Stripe de prueba y recibe una confirmación. Como administrador, el usuario puede consultar el pedido, el pago, el stock y el material necesario para preparar el regalo. La persistencia en MariaDB debe comprobarse.

El orden de fases es orientativo. Se puede validar una compra estándar antes de implementar todas las personalizaciones si eso permite aprender y reducir incertidumbre técnica desde la primera iteración.

## 8. Producción y costes preliminares

Para un catálogo reducido y tráfico inicial moderado, la opción considerada es un VPS Linux europeo con 4 vCPU y 8 GB de RAM. PrestaShop y MariaDB pueden compartir el servidor, con MariaDB accesible por la red interna de Docker, los archivos y datos persistentes, HTTPS en la entrada pública y copias de seguridad en un destino externo. La necesidad de ampliar recursos o contratar una base de datos gestionada dependerá del tráfico y la operación real.

```mermaid
flowchart TD
  Cliente[Cliente] --> Web[Dominio y HTTPS]
  subgraph VPS[Servidor Linux europeo]
    Web --> PS[PrestaShop]
    PS --> DB[(MariaDB en red privada)]
    PS --> Media[Archivos persistentes]
  end
  PS --> Stripe[Stripe comercial]
  PS --> SMTP[Correo transaccional]
  PS --> Carrier[Transportista]
  DB --> Backup[Almacenamiento externo de copias]
  Media --> Backup
```

Precios orientativos consultados el 18 de diciembre de 2026, sujetos a disponibilidad, ubicación, impuestos y condiciones de contratación. Aún no se ha elegido ni contratado proveedor.

| Opción | Recursos | Precio anunciado sin IVA |
| --- | --- | --- |
| OVHcloud VPS-2 | 4 vCPU, 8 GB RAM, 75 GB NVMe | Desde 7,21 €/mes |
| Hetzner CX33 | 4 vCPU, 8 GB RAM | 8,49 €/mes, excluida IPv4 |
| OVHcloud VPS-3 | 6 vCPU, 12 GB RAM, 100 GB NVMe | Desde 10,40 €/mes |

[OVHcloud VPS](https://www.ovhcloud.com/es-es/vps/) · [Hetzner, tarifas publicadas](https://docs.hetzner.com/general/infrastructure-and-availability/price-adjustment/).

| Concepto | Presupuesto mensual inicial orientativo |
| --- | --- |
| VPS | 8–12 € |
| PrestaShop, MariaDB y Docker Engine | Sin licencia adicional en la configuración propuesta |
| Dominio | 1–2 € prorrateados |
| HTTPS | 0 € si se utiliza un certificado gratuito |
| Copias externas | 3–6 € |
| Correo transaccional | 0–7 € según volumen |
| Total estimado | 12–27 € sin IVA al mes. Objetivo aproximado de 20–25 €. |

Este presupuesto contempla la infraestructura autogestionada. Las horas de configuración y mantenimiento, el transporte, las comisiones de cobro y posibles módulos de pago se presupuestarán según el modelo comercial. Como referencia, Stripe publica una tarifa de 1,5 % + 0,25 € para tarjetas estándar del EEE. Una venta de 30 € costaría 0,70 € de comisión con esa tarifa. Brevo ofrece un plan gratuito con 300 correos al día en la fecha consultada. [Tarifas de Stripe](https://stripe.com/es/pricing) · [Planes de Brevo](https://help.brevo.com/hc/es/articles/208589409-Informaci%C3%B3n-sobre-los-planes-de-precios-de-Brevo).

Antes de mover clientes reales se necesitará un despliegue reproducible, copias de seguridad de datos y ficheros con restauración comprobada, actualizaciones mantenidas y credenciales diferentes a las del laboratorio. El lanzamiento incluirá una validación de pagos, correos y logística con la empresa real.

## 9. Regulación y operación comercial

La primera hipótesis es una empresa que opera y vende en España. La situación jurídica y las obligaciones concretas deben confirmarse con el titular del negocio y, cuando corresponda, con su asesoría.

Asuntos identificados durante la conversación:

- Identificación de la empresa, actividad fiscal, precios, factura, condiciones de compra, envíos y devoluciones.
- Protección de datos de clientes y destinatarios, privacidad de fotos y mensajes, y consentimiento para comunicaciones comerciales y cookies cuando proceda.
- Registro sanitario que corresponda según la actividad, almacenamiento higiénico, trazabilidad y condiciones de conservación.
- Información alimentaria obligatoria antes de finalizar la compra y en la entrega, incluidos los alérgenos en cada producto.
- Revisión del derecho de desistimiento y de las excepciones realmente aplicables a productos personalizados, perecederos o precintados. La normativa española incorpora además una función de desistimiento en línea con efectos desde el 25/01/2027 en los supuestos aplicables.
- Obligaciones de envases y embalajes según el papel de la empresa en la cadena comercial.
- Requisitos aplicables de accesibilidad de comercio electrónico, incluida la posible exención de microempresas prestadoras de servicios.

La decisión de vender golosinas en sus envoltorios originales o manipularlas y reenvasarlas a granel es especialmente relevante para definir las obligaciones alimentarias. Aún está pendiente.

Fuentes consultadas:

- [AESAN — Comercialización de alimentos por internet](https://www.aesan.gob.es/operadores-economicos/comercializacion-alimentos-internet).
- [AESAN — Información alimentaria y etiquetado](https://aesan.gob.es/seguridad-alimentaria/informacion-alimentaria/etiquetado-general).
- [LSSI](https://www.boe.es/buscar/act.php?id=BOE-A-2002-13758) y [Ley de defensa de consumidores y usuarios](https://www.boe.es/buscar/act.php?id=BOE-A-2007-20555).
- [AEPD — Guía de cookies](https://www.aepd.es/guias/guia-cookies.pdf).
- [MITECO — Envases](https://www.miteco.gob.es/es/calidad-y-evaluacion-ambiental/temas/prevencion-y-gestion-residuos/flujos/envases.html).
- [Ley 11/2023 sobre accesibilidad de determinados productos y servicios](https://www.boe.es/buscar/act.php?id=BOE-A-2023-11022).

## 10. Pendientes del cliente y decisiones abiertas

| Área | Información o decisión pendiente |
| --- | --- |
| Marca | Nombre, logo, identidad, tono y posicionamiento exacto. |
| Productos | Número definitivo de cajas, fotos, dimensiones, contenido, variantes, pesos, precios, ingredientes y alérgenos. |
| Operación alimentaria | Envasados de origen o dulces a granel, responsable de preparación, almacenamiento y registro correspondiente. |
| Inventario | Si se controlarán únicamente cajas completas o también las existencias de cada dulce individual. |
| Personalización | Límites de longitud, formato de foto, suplemento, opciones sin mensaje y posibilidad de regalos anónimos. |
| Checkout | Registro obligatorio o compra como invitado, formas de pago adicionales y tratamiento de distintas direcciones de facturación y envío. |
| Transporte | Territorio de reparto, proveedor, tarifas, umbral de envío gratuito, plazos, festivos y disponibilidad para fechas exactas. |
| Hosting | Proveedor definitivo, dominio, correo, estrategia de copias y presupuesto autorizado. |
| Empresa | Titular, datos fiscales, cuenta Stripe real, contratos comerciales y políticas definitivas. |

Estas incógnitas se pueden representar mediante valores provisionales en el laboratorio. Las decisiones reales tendrán que incorporarse antes de publicar la tienda.

## 11. Colaboración entre Claude y Codex

El usuario ha especificado que trabajará con ambas IA. Este Markdown funciona como punto de partida compartido y debe reflejar las decisiones del usuario a medida que se concreten. Las dos IA deben poder identificar qué se ha implementado, qué se ha validado y qué queda pendiente.

Es recomendable que, tras cada fase, se anote aquí o en la documentación del proyecto la fecha, los archivos que se han modificado, los acuerdos técnicos, las pruebas superadas y los bloqueos pendientes. Se coordinarán los cambios si ambas IA trabajan simultáneamente sobre los mismos archivos y se comprobará el estado del proyecto antes de modificarlo.

### Estado al cierre de este documento

- **Análisis realizado.** Referencias funcional y visual, flujo de compra, preguntas de infraestructura, elección de MariaDB y propuesta de VPS.
- **Experiencia previa.** Laboratorio PrestaShop con Stripe Sandbox documentado en el hilo anterior.
- **Infraestructura nueva.** Fases 1 y 2 completadas en el proyecto Docker `regalos-lab`. Los cuatro pasos de personalización de la fase 3 se han validado hasta el checkout. El laboratorio contiene tres productos de prueba y una cuenta ficticia validada. Los contenedores del proyecto anterior continúan separados.
- **Siguiente paso.** Fase 7, preparar infraestructura y configuración de producción después de completar la validación integral de la tienda local. La integración usa temporalmente el modo test compartido autorizado en la fase 5.

## 12. Comprobación de compatibilidad (18/12/2026)

Se revisó la guía técnica propuesta por Claude (`GUIA-PRESTASHOP-MARIADB.md`) y las fuentes de los proveedores. Esta tabla documenta una combinación candidata, pendiente de instalación y pruebas integrales. La comprobación del motor Docker se realizó sin arrancar ni modificar los contenedores anteriores.

| Componente | Resultado y decisión técnica propuesta |
| --- | --- |
| PrestaShop | 9.2.2, publicada el 17/12/2026 con correcciones de seguridad. Su imagen oficial `prestashop/prestashop:9.2.2-7.0-classic-8.4` está publicada. |
| PHP | PrestaShop 9.2 admite PHP 8.4 y recomienda 8.5. Proponemos 8.4 inicialmente por la experiencia del laboratorio anterior y como opción conservadora para los módulos. Revalidar la compatibilidad de cada módulo con la versión concreta. |
| MariaDB | 11.4.14 LTS cumple el mínimo documentado de MariaDB 10.2. La etiqueta `mariadb:11.4.14` está publicada. Falta probar la instalación y las operaciones de tienda con esta combinación. |
| Docker local | Engine 29.9.3 y Compose 5.7.0 confirmados en el equipo. Los contenedores antiguos siguen detenidos. |
| Mailpit | Protocolo SMTP y puertos documentados (1025 interno y 8025 para la web de pruebas). Versión estable 1.35.1 publicada. Proponemos fijar su etiqueta al montar el laboratorio. |
| Stripe | Conector oficial mantenido disponible. No se pudo consultar la matriz exacta de PrestaShop 9.2.2 en su ficha del Marketplace ni recuperar la versión del módulo instalado en el laboratorio anterior. El repositorio antiguo de 202 ecommerce, archivado en 2023, solo declara compatibilidad hasta PrestaShop 8; se debe usar el paquete oficial vigente del Marketplace. Validar versión, PHP, instalación, pago, 3D Secure, reembolso y webhooks firmados en el laboratorio. |
| Bizum | Stripe admite Bizum en España para cuentas aprobadas. La documentación de medios de pago del conector PrestaShop no lo enumera, de modo que queda pendiente verificar si el conector concreto lo expone. Redsys sigue siendo una posible alternativa. |
| PayPal | PrestaShop Checkout v5 declara soporte para PrestaShop 9 y forma parte de Classic 9.2.2. Es opcional en el laboratorio inicial, que prioriza Stripe. |
| Correos / Correos Express | El módulo oficial v3.0.1 declara compatibilidad con PrestaShop 9.x. La prueba exacta con 9.2.2 y las expediciones quedarán para cuando se elija y contrate el transportista. |
| SEUR | Su página pública menciona PrestaShop 1.6. Hay que confirmar con el proveedor una versión compatible con la edición elegida antes de contar con esa integración. |
| Personalización | PrestaShop documenta campos de texto y fichero y acceso a los archivos desde el pedido. La coherencia entre el suplemento de foto, el fichero y cada línea de carrito requerirá validación específica. |
| Calendario | Existen módulos de terceros que declaran compatibilidad con la rama 9.2. Se compararán cuando se definan las reglas de entrega. También se puede integrar en un módulo propio. |
| Caddy y Redis | Caddy admite proxy inverso y transmite `X-Forwarded-Proto`. Es candidato para HTTPS en producción. Redis queda como optimización opcional que requeriría su configuración de caché y prueba de compatibilidad. |

Fuentes principales de esta comprobación:

- [PrestaShop 9.2.2, notas de versión](https://build.prestashop-project.org/news/2026/prestashop-9-2-2-maintenance-release/), [requisitos oficiales](https://devdocs.prestashop-project.org/9/basics/installation/system-requirements/) e [imágenes oficiales](https://hub.docker.com/r/prestashop/prestashop/tags/).
- [MariaDB 11.4.14 y ciclo de mantenimiento](https://mariadb.org/mariadb-server-12-3-11-8-11-4-and-10-11-q4-2026-maintenance-releases/) e [imagen MariaDB](https://hub.docker.com/_/mariadb/tags/).
- [Mailpit Docker](https://mailpit.axllent.org/docs/install/docker/) y [versiones](https://github.com/axllent/mailpit/releases).
- [Stripe para PrestaShop](https://docs.stripe.com/use-stripe-apps/prestashop), [configuración del conector](https://docs.stripe.com/use-stripe-apps/prestashop/configuration), [webhooks](https://docs.stripe.com/webhooks), [Bizum](https://docs.stripe.com/payments/bizum) y [repositorio histórico archivado](https://github.com/202-ecommerce/stripe_official).
- [PrestaShop Checkout](https://github.com/PrestaShopCorp/ps_checkout), [documentación de personalización](https://help-center.prestashop.com/hc/en-us/articles/115000612831--Add-a-customizable-product) y [validación de compatibilidad de módulos](https://help-center.prestashop.com/hc/en-us/articles/11453040968594-Choosing-a-module-or-theme-compatible-with-your-store).
- [Módulo Correos](https://www.correos.es/es/es/empresas/ecommerce/agiliza-la-gestion-de-tus-pedidos/prestashop), [módulo SEUR](https://www.seur.com/es/empresas/integracion-con-seur/plugin-prestashop/), [ejemplo de calendario de terceros](https://rekire.com/gb/prestashop-modules/312-rkr-delivery-date-pro-the-customer-chooses-the-delivery-date-and-time-slot-at-checkout.html) y [Caddy reverse proxy](https://caddyserver.com/docs/caddyfile/directives/reverse_proxy).

La compatibilidad documental permite valorar una actualización futura. El usuario decidió posteriormente conservar por ahora el conjunto de versiones contrastadas del laboratorio anterior para reducir incertidumbre en las primeras pruebas. Los resultados de la instalación se detallan en la sección siguiente. La combinación 9.2.2/11.4 aún no se ha ejecutado y el pago completo con Stripe sigue pendiente en la nueva tienda.

## 13. Resultado de la fase 1 (18/12/2026)

**Estado: completada y verificada.** El usuario autorizó iniciar la fase 1 y prefirió reutilizar las versiones conocidas de PrestaShop y MariaDB. El laboratorio está accesible únicamente por la interfaz local del ordenador. Se mantiene la intención de validar una versión de PrestaShop con los parches de seguridad vigentes antes de publicar la tienda.

### Configuración ejecutada

| Componente | Valor confirmado |
| --- | --- |
| Proyecto Compose | `regalos-lab`, independiente de `prestashop-lab` |
| PrestaShop | 9.1.3, imagen `prestashop/prestashop:9.1.3-5.0-classic-8.4-apache` |
| PHP | 8.4.15 |
| MariaDB | 10.11.18, misma imagen local del laboratorio anterior, fijada por digest en Compose |
| Mailpit | 1.35.1 |
| Tienda de prueba | `http://127.0.0.1:8081/` |
| Administración | `http://127.0.0.1:8081/admin-dev/` |
| Correo de prueba | `http://127.0.0.1:8025/` |
| Cuenta administrativa | `admin@regalos.test`, contraseña local guardada en `.env` excluido de Git |
| SMTP | `mailpit:1025`, sin autenticación ni cifrado dentro de la red privada de Docker |
| Volúmenes | `regalos-lab_ps_html`, `regalos-lab_db_data`, `regalos-lab_mailpit_data` |

Archivos nuevos de la fase 1: [compose.yaml](compose.yaml), [.env.example](.env.example) y `.gitignore`. Se generó un `.env` local con credenciales independientes del proyecto anterior. El modo de desarrollo está desactivado y `PS_INSTALL_AUTO=0` tras finalizar el instalador.

El primer intento falló porque esta versión del instalador buscaba `admin-dev` al instalar los recursos de administración incluso tras renombrar la carpeta a `admin-lab`. Se corrigió el nombre a `admin-dev`, como en el entorno anterior, y se recrearon exclusivamente los dos volúmenes recién generados de la instalación fallida. El segundo intento terminó correctamente.

### Validaciones realizadas

| Comprobación | Resultado |
| --- | --- |
| Puertos locales 8081 y 8025 disponibles antes de instalar | OK |
| `docker compose config --quiet` | OK |
| Instalación completa de PrestaShop y MariaDB | OK |
| MariaDB y Mailpit saludables | OK |
| Tienda y pantalla de administración, HTTP 200 | OK |
| Credenciales de administrador verificadas mediante la función nativa de PrestaShop | OK |
| Correo de prueba generado mediante `Mail::sendMailTest` y recibido en Mailpit | OK |
| Persistencia de configuraciones, cuenta y correo tras `docker compose down` y `docker compose up -d --pull never` | OK |
| El laboratorio previo sigue detenido | OK |

La instalación creó datos de demostración de PrestaShop (19 productos y 5 pedidos de ejemplo). El primer paso de la fase 2 será limpiar estos datos de ejemplo y preparar los dos o tres productos ficticios específicos del proyecto. Ninguna compra real se ha realizado.

La tienda está en funcionamiento. Los comandos habituales para operar este laboratorio desde su carpeta son `docker compose ps`, `docker compose up -d --pull never` y `docker compose down`. El último comando conserva los volúmenes mientras que la opción `-v` los elimina, por lo que se reserva para un reinicio de datos decidido expresamente.

## 14. Resultado de la fase 2 (18/12/2026)

**Estado: completada y verificada.** Se ha preparado un catálogo de tres productos y se ha probado la gestión de clientes y del carrito a través del frontend real de PrestaShop y comprobaciones de integración locales. Se conserva la versión de PrestaShop 9.1.3 y MariaDB 10.11.18 fijada en la fase 1. La tienda continúa en `http://127.0.0.1:8081/`, con el back-office en `/admin-dev/` y Mailpit en el puerto 8025.

### Limpieza de la muestra y configuración regional

El inventario inicial contenía exactamente los 19 productos, 5 pedidos y 2 clientes de demostración identificados al finalizar la instalación. El módulo histórico `pscleaner` está archivado y no se incorporó al laboratorio. Se reutilizó el instalador nativo de PrestaShop con `--fixtures=0` y volúmenes limpios. La configuración permanece en español, España y EUR.

Los volúmenes actuales de la aplicación y la base de datos se llaman `regalos-lab_ps_html_clean` y `regalos-lab_db_data_clean`. Los volúmenes iniciales `regalos-lab_ps_html` y `regalos-lab_db_data` se conservaron como respaldo, sin conectarlos a la tienda actual. Mailpit mantiene `regalos-lab_mailpit_data` para conservar los correos anteriores. El archivo Compose refleja estos nombres. La cuenta anónima interna `anonymous@psgdpr.com`, desactivada y creada por el módulo GDPR, permanece en la nueva base. Los pedidos de demostración ya no aparecen en la tienda actual y hay cero pedidos.

### Catálogo de prueba

| Producto | Referencia | Precio provisional | Stock final |
| --- | --- | --- | --- |
| Caja de golosinas | `RGL-LAB-01` | 19,90 € | 10 |
| Caja de chocolates | `RGL-LAB-02` | 24,90 € | 10 |
| Caja mixta | `RGL-LAB-03` | 29,90 € | 10 |

Los productos pertenecen a la categoría Cajas de regalo y disponen de imágenes provisionales creadas para probar la carga y visualización de imágenes. Se crearon con los modelos y métodos nativos de PrestaShop mediante [scripts/seed-catalog.php](scripts/seed-catalog.php). Este script configura la tienda de laboratorio y repone el stock inicial a diez unidades al ejecutarse, por lo que se reserva para preparar el catálogo ficticio.

El script se ejecutó como `www-data`. Inicialmente se detectó un directorio de caché generado con propietario root; se corrigió la propiedad de `var/cache` y la carga posterior finalizó correctamente. Las imágenes y fichas de los tres productos se han visto en el frontend.

Los precios son datos de prueba sin una regla de IVA asignada (`id_tax_rules_group=0`). La fiscalidad de los productos y los suplementos deberá configurarse según la actividad real antes de vender. El coste de transporte aparece como gratuito en este carrito básico; las modalidades y tarifas de envío del negocio corresponden a la fase 4.

### Validación funcional

| Prueba | Resultado |
| --- | --- |
| Ver los tres productos, precios e imágenes en la tienda | OK |
| Acceder a una ficha y ver referencia, precio y stock | OK |
| Registro por el formulario real de PrestaShop | OK. Cliente ficticio `Cliente Prueba`, correo `cliente.fase2@regalos.test`. |
| Correo de bienvenida | OK, recibido en Mailpit. |
| Guardar una dirección desde la cuenta personal | OK. Datos completamente ficticios. El formulario español solicita identificación fiscal, requisito que deberá reconsiderarse para los destinatarios de regalos en la fase 4. |
| Cerrar sesión y volver a entrar | OK. Una contraseña incorrecta produjo un error de autenticación y la correcta permitió acceder. |
| Recuperar contraseña | OK. Se solicitó desde la web, llegó el correo a Mailpit, se completó el cambio mediante una prueba HTTP local y se confirmó que la contraseña anterior dejó de funcionar y la nueva permite iniciar sesión. |
| Añadir dos productos al carrito | OK. Golosinas + chocolates = 44,80 €. |
| Incrementar y reducir cantidad | OK. Dos cajas de golosinas y una de chocolates = 64,70 €, y al reducir volvió a 44,80 €. |
| Eliminar una línea | OK. Quedó una caja de golosinas por 19,90 €. |
| Recuperar el carrito después de cerrar e iniciar sesión | OK tras activar la opción nativa `PS_CART_FOLLOWING=1`, inicialmente desactivada. |
| Agotar existencias | OK. Se puso temporalmente a cero la caja mixta. El servidor rechazó añadirla, no creó una línea en el carrito y la ficha desactivó el botón de compra y mostró que estaba agotada. El stock se restauró a 10. |
| Estado final | 3 productos activos, 30 unidades en total, 0 pedidos, 1 cliente ficticio activo con 1 dirección, carrito persistente de 1 caja de golosinas y panel de administración HTTP 200. |

La primera vez que se verificó la recepción por Mailpit se filtraron mal los campos del destinatario. Al consultar el listado y el mensaje completo se confirmó la llegada de los correos de bienvenida, confirmación de recuperación y nueva contraseña. No se envió ningún correo a un destinatario externo.

Las credenciales de administrador continúan en el `.env` local. Para repetir las pruebas como cliente, también se han anotado allí `TEST_CUSTOMER_EMAIL` y `TEST_CUSTOMER_PASSWD` para la cuenta ficticia, con la contraseña nueva resultante de la recuperación. El archivo está excluido de Git.

**Próxima fase:** desarrollar y validar los campos de remitente y dedicatoria y el caso de fotografía opcional con recargo. El checkout de pago todavía no se ha configurado ni se ha creado un pedido real en esta tienda.

## 15. Fase 3 — Personalización de los regalos

El usuario decidió avanzar en cuatro pasos, comprobando cada uno antes de continuar.

1. Configurar y probar los campos nativos de remitente, dedicatoria y fotografía.
2. Crear e instalar nuestro módulo.
3. Programar y probar el suplemento de la fotografía.
4. Validar que cada regalo conserva su propia personalización y precio en el carrito.

### Paso 1 — Campos nativos

Se configuraron los tres productos ficticios con los campos nativos de PrestaShop. El script reproducible [scripts/configure-customizations.php](scripts/configure-customizations.php) usa `SetProductCustomizationFieldsCommand`, el mismo mecanismo que emplea el back-office, y conserva los identificadores de los campos existentes al actualizar su configuración. El comando ejecutado desde la carpeta del proyecto fue:

```powershell
Get-Content scripts/configure-customizations.php -Raw -Encoding UTF8 | docker compose exec -T --user www-data prestashop php
```

| Campo | Tipo | Obligatorio |
| --- | --- | --- |
| ¿Quién lo envía? | Texto | Sí |
| ¿Qué quieres decirle? | Texto | Sí |
| Fotografía (opcional) | Archivo de imagen | No |

La implementación nativa almacena una personalización en `customization`, sus valores en `customized_data` y vincula su identificador a la línea de `cart_product`. El archivo de imagen y su miniatura se guardan en la carpeta de subidas de PrestaShop. El precio de la personalización es cero por defecto.

| Prueba | Resultado |
| --- | --- |
| Los tres productos muestran dos textos obligatorios y una imagen opcional | OK |
| Botón de añadir al carrito antes de completar la personalización | Deshabilitado en las tres fichas |
| Guardar con uno de los dos textos ausente en la ficha | El botón permanece deshabilitado. PrestaShop puede guardar un borrador incompleto. |
| Regalo con remitente y dedicatoria, sin fotografía | OK. Carrito de prueba con personalización 1, total 19,90 €. |
| Regalo con remitente, dedicatoria y fotografía | OK. Personalización 2 vinculada al carrito correspondiente. Imagen y miniatura presentes en el servidor, total 19,90 €. |
| Añadir directamente por HTTP un borrador sin dedicatoria, eludiendo el botón deshabilitado | **Limitación nativa detectada.** El servidor aceptó la solicitud y permitió incluir el regalo incompleto en un carrito de prueba. Debe impedirse desde el módulo propio. |
| Stock de las tres cajas y pedidos | 10 unidades por producto, 0 pedidos. |

Los dos regalos completos se probaron en carritos de invitados independientes. Queda por comprobar en el paso 4 la coexistencia de varias personalizaciones dentro del mismo carrito. La fotografía todavía no tiene recargo. El módulo propio deberá aplicar el suplemento desde el servidor y verificar que los valores obligatorios pertenecen a la personalización, producto y carrito correctos, incluida la protección frente a una petición directa que eluda la interfaz. Se conserva temporalmente la línea anterior de la fase 2 sin personalización como dato de prueba creado antes de habilitar los campos.

**Estado al finalizar el paso 1:** los campos nativos y el recorrido normal funcionan, con la limitación de validación del servidor descrita arriba. El siguiente paso es crear e instalar el módulo `regalos`. El suplemento provisional previsto es de 3,50 € por caja con fotografía y se implementará en el paso 3.

### Paso 2 — Creación e instalación del módulo `regalos` (19/12/2026)

**Estado: completado y probado.** El usuario autorizó avanzar al paso 2 tras revisar la arquitectura de PrestaShop. Se creó [modules/regalos/regalos.php](modules/regalos/regalos.php), versión `0.1.0`, con la clase `Regalos` que hereda de `Module`. Declara compatibilidad con la versión de PrestaShop 9.1.3 actualmente probada. `install()` registra el módulo en `actionCartUpdateQuantityBefore`, y `hookActionCartUpdateQuantityBefore($params)` es el método que invoca PrestaShop al actualizar una línea del carrito.

Se añadió a [compose.yaml](compose.yaml) el montaje de desarrollo `./modules/regalos:/var/www/html/modules/regalos`. Así el código del módulo vive en la carpeta del proyecto compartida por Claude y Codex y se ejecuta directamente desde el contenedor. El resto de PrestaShop sigue en el volumen `regalos-lab_ps_html_clean` y MariaDB en `regalos-lab_db_data_clean`. El tema activo confirmado es Hummingbird.

La instalación se realizó desde PowerShell, en la carpeta del proyecto y utilizando los comandos nativos:

```powershell
docker compose config --quiet
docker compose up -d --no-deps --pull never prestashop
docker compose exec -T --user www-data prestashop php -l /var/www/html/modules/regalos/regalos.php
docker compose exec -T --user www-data prestashop php bin/console prestashop:module install regalos --env=prod --no-debug --no-interaction
```

| Comprobación | Resultado |
| --- | --- |
| Configuración Compose y montaje del directorio del módulo | OK. Se recreó únicamente el contenedor PrestaShop, conservando el volumen existente. |
| Sintaxis PHP e instalación por CLI | OK |
| Módulo instalado, habilitado y registrado en el hook del carrito | OK, verificación mediante la API de módulos de PrestaShop |
| Añadir al carrito una caja con dedicatoria válida desde el frontend | OK. La respuesta fue HTTP 200 y el carrito mostró el mensaje y el precio base de 19,90 €. |
| Ejecución del método propio desde una petición real | OK. Se confirmó con un mensaje temporal en los registros de Apache, retirado tras la prueba. |
| Tienda y back-office tras retirar el diagnóstico | HTTP 200 en ambos |
| Catálogo y pedidos | 3 productos, 10 unidades por producto, 0 pedidos |

El método del hook queda preparado para la siguiente implementación. En PrestaShop 9.1.3, `classes/Cart.php` llama a `Hook::exec('actionCartUpdateQuantityBefore', $data)` y proporciona el carrito, producto, identificador de personalización, cantidad y operación. `classes/Customization.php::getCustomizationPrice()` suma el campo `price` de `ps_customized_data`, y `classes/Product.php` incorpora ese importe al precio unitario si existe personalización. Estos son los mecanismos nativos previstos para el paso 3.

**Siguiente paso pendiente:** implementar y probar el suplemento provisional de 3,50 € por caja con fotografía, incluida la validación del servidor de los datos de personalización obligatorios. Después, en el paso 4, verificar varias líneas personalizadas con diferentes fotografías y precios dentro del mismo carrito.

### Paso 3 — Suplemento de fotografía y validación del servidor (19/12/2026)

**Estado: completado y probado.** Módulo `regalos` actualizado a la versión `0.2.0`. El código está en [modules/regalos/regalos.php](modules/regalos/regalos.php), y [modules/regalos/upgrade/upgrade-0.2.0.php](modules/regalos/upgrade/upgrade-0.2.0.php) permite registrar el segundo hook al actualizar la versión instalada.

#### Implementación

- `PHOTO_SURCHARGE` define el importe provisional de 3,50 € por unidad con fotografía. En el laboratorio los productos todavía no tienen IVA asignado y la moneda base es EUR. La fiscalidad del suplemento y su precio comercial definitivo deben confirmarse posteriormente.
- `actionCartUpdateQuantityBefore` comprueba la personalización exacta en cada incremento de cantidad y asigna `3.50` a `ps_customized_data.price` en la fila de archivo de la fotografía. PrestaShop suma ese precio al del producto mediante su lógica nativa y multiplica el total unitario por la cantidad de la línea. Asignar el precio evita acumular el importe si se vuelve a incrementar la cantidad. No se altera el precio de catálogo.
- El módulo comprueba que la personalización pertenece al carrito y al producto, que los textos obligatorios están presentes y que la fotografía y su miniatura existen. Se limita la regla comercial a las referencias de los tres productos ficticios `RGL-LAB-01`, `RGL-LAB-02` y `RGL-LAB-03`. Al crear el catálogo real será necesario adaptar esta selección.
- `actionFrontControllerInitAfter` permite mostrar un error convencional en la respuesta del carrito, antes de que su controlador procese una adición incompleta. También comprueba la pertenencia de las personalizaciones al incrementar, reducir o retirar líneas desde el controlador. Al acceder al checkout, valida las líneas de regalos y devuelve al carrito los casos inválidos que pudieran existir de fases anteriores. El hook de cálculo de precio mantiene su propia validación para llamadas al modelo de carrito.
- Se actualizó [scripts/configure-customizations.php](scripts/configure-customizations.php) para mostrar la etiqueta `Fotografía (opcional, +3,50 €)` en las tres fichas. Se conservaron los identificadores de los campos y sus personalizaciones existentes. La cifra de la etiqueta y `PHOTO_SURCHARGE` se deben actualizar conjuntamente cuando se defina el precio comercial.

El módulo se actualizó con `docker compose exec -T --user www-data prestashop php bin/console prestashop:module upgrade regalos --env=prod --no-debug --no-interaction`. Se repitió después el script de configuración de campos y se confirmó en la base de datos la versión 0.2.0 y el registro de los dos hooks.

#### Pruebas a través de la tienda local

| Caso | Resultado |
| --- | --- |
| Caja de golosinas, sin foto | 19,90 € |
| Caja de golosinas, con foto | 23,40 € |
| Aumentar a 2 unidades con la misma personalización | 46,80 €; suplemento de 3,50 € por unidad |
| Reducir de 2 a 1 unidad | 23,40 € |
| Caja de chocolates con foto | 28,40 € |
| Caja mixta con foto | 33,40 € |
| Retirar foto antes de añadir la caja | 19,90 € y sin recargo |
| Enviar personalización sin remitente o sin dedicatoria | Rechazada con mensaje de validación |
| Enviar ID inexistente (0), de otro carrito o de otro producto | Rechazado |
| Intentar eliminar la personalización de otro carrito | Rechazado; el regalo propietario conserva su foto y precio |
| Eliminar una personalización propia del carrito | OK |
| Llamar directamente a `Cart::updateQty()` con la personalización incompleta del paso 1 | Rechazada mediante `ModuleErrorException` |
| Acceder al checkout desde un carrito válido | HTTP 200, ruta `/pedido` |
| Acceder al checkout con la cuenta de fase 2 cuyo carrito anterior no tenía personalización | Redirección al carrito mostrando el error |

Se revisaron las filas de MariaDB para comprobar los importes persistidos: los regalos con fotografía tienen `price=3.500000` en su campo de archivo y los regalos sin foto tienen suplemento cero. El carrito ficticio previo con foto (cart 3, personalización 2) se actualizó usando el método del módulo y quedó con precio unitario de 23,40 €. Se han conservado las líneas incompletas antiguas para demostrar la validación del checkout. No se ha realizado ningún pago ni pedido.

**Siguiente paso:** validar desde un mismo carrito dos regalos del mismo producto con dedicatorias distintas, uno con fotografía y otro sin ella, así como sus precios, cantidades y eliminación independiente. Los casos probados en este paso se han ejecutado principalmente con carritos independientes. La validación de pagos y pedidos completos sigue pendiente, igual que la adaptación del diseño.

### Paso 4 — Varias personalizaciones en un único carrito (19/12/2026)

**Estado: completado y probado.** Se ejecutaron dos recorridos de compra en sesiones HTTP de invitado independientes. En cada recorrido se añadieron sucesivamente tres cajas del mismo producto (`RGL-LAB-01`), cada una con su remitente y dedicatoria, y se conservaron los identificadores de personalización propios. Se utilizaron dos imágenes ficticias distintas del catálogo como fotografías de prueba.

| Línea | Remitente | Dedicatoria | Fotografía | Precio unitario |
| --- | --- | --- | --- | --- |
| A | Remitente A | Dedicatoria A - aniversario | Sin foto | 19,90 € |
| B | Remitente B | Dedicatoria B - cumpleaños | Foto 1 | 23,40 € |
| C | Remitente C | Dedicatoria C - sorpresa | Foto 2 | 23,40 € |

| Prueba | Resultado |
| --- | --- |
| Añadir A, B y C sucesivamente | 3 líneas independientes, 3 unidades, total 66,70 € |
| Verificar la respuesta del carrito por identificador de personalización | Cada línea contiene exclusivamente sus dos textos y su fotografía opcional. Fotos B y C con referencias distintas. |
| Recargar el carrito | Las tres dedicatorias siguen visibles |
| Aumentar exclusivamente B a dos unidades | A=19,90 €, B=46,80 €, C=23,40 €. Total 90,10 €. |
| Reducir B a una unidad | Total 66,70 € |
| Eliminar exclusivamente B | A y C conservan precio y dedicatoria. Total 43,30 €. |
| Verificación de MariaDB después de eliminar B | La personalización 20 y sus valores dejaron de existir. A (19) y C (21) permanecen en el mismo carrito 20 y C conserva la imagen y miniatura. |
| Verificación de un segundo carrito completo | Carrito 21 con las personalizaciones 22 (sin foto), 23 y 24 (cada una con su archivo distinto). Los suplementos son 0,00 €, 3,50 € y 3,50 €, y los hashes SHA-256 de las dos fotografías difieren. Ambos archivos y sus miniaturas existen. Los precios obtenidos mediante `Cart::getProducts(true)` suman 66,70 €. |
| Acceso al checkout con las tres personalizaciones | HTTP 200 en `/pedido` |
| Stock y pedidos | 10 unidades por producto, 0 pedidos. |

La prueba inicial de suma de precios mediante `Cart::getOrderTotal()` en CLI necesitaba un contenedor Symfony que no estaba inicializado. Se verificó el total de la respuesta HTTP real y después se confirmó sumando los importes de línea devueltos por la API nativa `Cart::getProducts(true)`. No fue necesario modificar el módulo `regalos` ni el núcleo de PrestaShop para superar las pruebas. Se conservó el segundo carrito ficticio completo para futuras comprobaciones.

**Resultado de los cuatro pasos:** la personalización y el suplemento funcionan hasta el checkout, con múltiples regalos de un mismo producto y sus propios datos y precios. La persistencia en el pedido confirmado, la recuperación de las fotografías desde el back-office y la integración del pago se verificarán dentro del circuito integral. La próxima fase de desarrollo prevista es la 4, gestión de envíos y fechas de entrega.

## 16. Fase 4 — Envíos y calendario (19/12/2026)

El usuario autorizó comenzar la fase 4 y pidió explicar previamente la arquitectura y avanzar paso a paso. Se propone la siguiente secuencia:

1. Verificar los datos del comprador frente a los del destinatario y la dirección de facturación mediante el checkout nativo de PrestaShop.
2. Configurar y probar dos servicios de transporte ficticios mediante las entidades nativas de transportistas, zonas, rangos y tarifas. Envío estándar de 3,90 € (2–4 laborables) y entrega en fecha seleccionada de 6,90 €. Importes y condiciones provisionales.
3. Programar un módulo propio de envíos (nombre propuesto `regalosenvios`) para el calendario, con fechas válidas calculadas y comprobadas desde el servidor. Configurar reglas ficticias explícitas de preparación y días laborables antes de probarlas. Las fechas reales, festivos, capacidad y hora de corte deberán corresponder a la operativa y contrato del negocio.
4. Verificar persistencia de la fecha elegida en el carrito, cambio de modalidad, fechas inválidas y retorno al checkout. Prever su asociación al pedido y consulta desde el back-office. La prueba sobre un pedido confirmado se completará en el circuito integral.

El checkout se plantea inicialmente con una única dirección de entrega para todas las cajas del carrito. La cuenta del comprador y la dirección de entrega pueden contener personas distintas. PrestaShop vincula también una dirección de facturación al carrito. No se necesita una tabla de destinatarios propia para este recorrido.

Se ha comprobado en el código instalado de PrestaShop 9.1.3 que `CheckoutDeliveryStep` utiliza `displayCarrierExtraContent` para contenido adicional del servicio integrado por un módulo y `actionValidateStepComplete` para validar la entrega seleccionada. Ambos se dirigen al módulo asociado al transportista (`is_module`, `external_module_name`). Este mecanismo es candidato para la entrega programada simulada. La fecha se almacenará mediante datos propios asociados al carrito y posteriormente al pedido. Los costes de transporte se calcularán en el servidor por el mecanismo nativo de transportistas. La integración con el operador comercial se validará cuando exista un contrato y se conozca su módulo/API.

### Paso 1 — Comprador, destinatario y dirección de facturación

**Estado: completado y probado.** PrestaShop ofrece la separación mediante `ps_customer`, `ps_address` y las columnas `id_address_delivery` e `id_address_invoice` de `ps_cart`. Se ha utilizado el checkout nativo de Hummingbird.

Se creó [scripts/configure-addresses.php](scripts/configure-addresses.php). Utiliza los modelos nativos `Country`, `AddressFormat` y `CustomerAddress` para configurar el formulario español del laboratorio. Ejecutado mediante:

```powershell
Get-Content scripts/configure-addresses.php -Raw -Encoding UTF8 | docker compose exec -T --user www-data prestashop php
```

El formulario incluye nombre, apellidos, calle, complemento opcional, código postal, población, provincia, país y teléfono. Se conservan empresa e identificador fiscal de empresa como campos opcionales útiles para facturación. El teléfono se ha marcado obligatorio mediante la configuración nativa de `CustomerAddress`. Para el laboratorio se desactivó la exigencia de DNI en España y se retiró del formato de la dirección para evitar pedirlo al destinatario ficticio. Estos ajustes son de prueba y requieren revisar la fiscalidad y facturación de producción antes de lanzar la tienda. No se modificaron los ficheros del núcleo.

| Prueba | Resultado |
| --- | --- |
| Crear una cuenta compradora ficticia desde el registro nativo y añadir un regalo personalizado | OK. Cliente `cliente.fase4-0a55b280@regalos.test`, personalización 28. |
| Campos obligatorios y complemento opcional en el checkout | OK. Provincia visible y DNI ausente. |
| Enviar dirección con teléfono vacío | Rechazado por el servidor con el mensaje «Campo requerido». |
| Enviar un código postal `ABCDE` | Rechazado por el servidor (formato de cinco cifras). |
| Introducir dirección de entrega con una persona diferente del comprador | OK. Destinataria Regalo, Barcelona. |
| Elegir facturación independiente y guardar los datos de la compradora | OK. Compradora Prueba, Madrid. |
| Persistencia en MariaDB | Cliente 6, carrito 25, personalización 28, entrega 3, facturación 4. Ambas direcciones pertenecen a la cuenta compradora y contienen personas, teléfonos y provincias distintos. Solo existen las dos direcciones válidas de esta prueba. |
| Recargar el checkout tras guardar las direcciones | HTTP 200, selección de envío disponible. |
| Pedidos | 0. No se realizó ningún pago ni envío. |

Se realizaron varias pruebas de registro con cuentas ficticias independientes para comprobar los errores del formulario. Inicialmente el control automatizado del texto de error no reconocía la traducción real, aunque el servidor rechazaba la dirección. Después de ajustar las comprobaciones a los mensajes nativos se completó el recorrido. Los transportistas y el calendario siguen con la configuración previa hasta el siguiente paso de esta fase.

### Paso 2 — Modalidades y tarifas de transporte

**Estado: completado y probado.** Se creó [scripts/configure-carriers.php](scripts/configure-carriers.php), que utiliza los modelos nativos de PrestaShop `Carrier`, `RangePrice`, sus asociaciones de zonas y grupos y el sistema de precios de entrega. Dispone de una protección para que solo pueda ejecutarse en el laboratorio local previsto.

```powershell
Get-Content scripts/configure-carriers.php -Raw -Encoding UTF8 | docker compose exec -T --user www-data prestashop php
```

| Modalidad | ID actual y referencia estable | Precio provisional | Configuración |
| --- | --- | --- | --- |
| Envío estándar | ID 2, referencia 2 | 3,90 € | 2–4 días laborables de prueba, transportista predeterminado |
| Entrega en fecha seleccionada | ID 3, referencia 3 | 6,90 € | Servicio programado de prueba, calendario pendiente |

Las referencias nativas se guardan en la configuración de PrestaShop bajo `REGALOS_CARRIER_STANDARD_REFERENCE` y `REGALOS_CARRIER_SCHEDULED_REFERENCE`. En el paso 3 el módulo de calendario deberá localizar el transportista programado mediante su referencia estable (por ejemplo, `Carrier::getCarrierByReference()`), ya que PrestaShop puede generar un nuevo ID de transportista conservando su referencia cuando se edita en administración.

Se utiliza la zona nativa `Europe` (ID 1) porque España es el único país activo del laboratorio y sus 52 provincias están asignadas a dicha zona. Los tres grupos de cliente tienen acceso a ambos transportistas. Cada servicio tiene un único rango basado en el subtotal (0–100.000 € y comportamiento de tarifa de rango máximo), coste fijo por envío, impuesto provisional sin regla de IVA y sin gastos de manipulación adicionales. Los umbrales de envío gratuito siguen desactivados. Esta cobertura y las tarifas son simuladas y deberán ajustarse a las zonas, exclusiones y condiciones del transportista contratado. No se conectó un operador externo. La opción nativa `Click and collect` del instalador quedó desactivada, conservada en la base de datos. Se ejecutó dos veces el script y se confirmó que no duplica servicios, rangos ni tarifas.

#### Pruebas de checkout

Se creó la cuenta ficticia `cliente.envios-cf3ada2b@regalos.test` para repetir las pruebas de esta fase. Sus credenciales locales están en el archivo `.env` excluido de Git, variables `SHIPPING_TEST_CUSTOMER_EMAIL` y `SHIPPING_TEST_CUSTOMER_PASSWD`. Se conservó su carrito 26 con las personalizaciones 29 (caja de golosinas sin foto, 19,90 €) y 30 (caja de golosinas con foto, 23,40 €). El comprador y las direcciones de entrega 5 y facturación 6 se guardaron desde el checkout nativo.

| Prueba | Resultado |
| --- | --- |
| Las dos modalidades aparecen en el checkout | OK. Solo envío estándar y entrega en fecha seleccionada. |
| Seleccionar envío estándar para las dos cajas | 43,30 € + 3,90 € = 47,20 €. |
| Seleccionar entrega programada | 43,30 € + 6,90 € = 50,20 €. |
| Volver a envío estándar | Total 47,20 €. |
| Recarga y recuperación del carrito al iniciar una nueva sesión | OK; se conserva el servicio elegido y su precio. |
| Confirmar cada modalidad de envío | OK; ambas permiten llegar al paso de pago. La obligación de seleccionar fecha corresponde al paso 3. |
| Guardar comentario de entrega | OK, persistencia del texto de prueba en `ps_message`. |
| Persistencia en MariaDB | Carrito 26 mantiene las personalizaciones 29 y 30, direcciones 5 y 6 y `id_carrier=2` (estándar), con la opción `2,` para la dirección de entrega. |
| Stock y pedidos | 10 unidades por producto, 0 pedidos, sin pagos ni expediciones. |

La primera comparación del total en PowerShell marcó una discrepancia por la conversión de tipos numéricos pese a que el HTML devolvía 43,30 €, 3,90 € y 47,20 €. Se repitió la prueba con comparaciones decimales exactas y se verificaron las dos tarifas, los cambios y su persistencia. El cálculo se realiza con el sistema nativo de PrestaShop y no requiere una modificación del módulo de personalización `regalos`.

**Siguiente paso:** desarrollar el módulo del calendario de entrega, asociarlo al servicio programado mediante su referencia y comprobar que el envío estándar puede continuar directamente mientras el programado requiere una fecha válida. El transportista comercial sigue pendiente de selección y contratación.

### Paso 3 — Módulo de calendario de entrega

**Estado: completado y probado.** Módulo propio `regalosenvios` versión `0.1.0`, instalado en PrestaShop 9.1.3. Se añadió el montaje `./modules/regalosenvios:/var/www/html/modules/regalosenvios` a Compose y se recreó únicamente el contenedor PrestaShop, conservando el volumen de la aplicación y el de MariaDB.

| Archivo | Función |
| --- | --- |
| [modules/regalosenvios/regalosenvios.php](modules/regalosenvios/regalosenvios.php) | Instalación, asociación con transportista, hooks, persistencia y coordinación del checkout. |
| [modules/regalosenvios/src/DeliveryCalendar.php](modules/regalosenvios/src/DeliveryCalendar.php) | Reglas de disponibilidad de fechas, comprobadas de forma independiente con un reloj que puede fijarse en las pruebas. |
| [modules/regalosenvios/views/templates/hook/calendar.tpl](modules/regalosenvios/views/templates/hook/calendar.tpl) | Calendario de meses con días habilitados y bloqueados en la entrega programada. |
| [modules/regalosenvios/views/css/calendar.css](modules/regalosenvios/views/css/calendar.css) | Cuadrícula del calendario y representación básica, responsiva y navegable por teclado. |

El módulo localiza el transportista mediante `REGALOS_CARRIER_SCHEDULED_REFERENCE` (referencia estable 3) y lo vincula usando `is_module=true`, `external_module_name=regalosenvios`, `need_range=true` y `shipping_external=false`. Esta última opción mantiene el cálculo nativo de la tarifa de 6,90 €. El envío estándar (referencia 2) sigue siendo nativo. El script de configuración de transportistas respeta la desactivación de un módulo asociado. El módulo de calendario desactiva el servicio programado si se deshabilita y conserva las fechas registradas en su tabla.

Instalación ejecutada mediante `docker compose exec -T --user www-data prestashop php bin/console prestashop:module install regalosenvios --env=prod --no-debug --no-interaction`.

#### Reglas provisionales de disponibilidad

Se utiliza la zona horaria `Europe/Madrid`, preparación de lunes a viernes, hora límite de 17:00 y un día laborable de transporte desde el día de preparación. Si el pedido llega a partir de las 17:00 o en un día no laborable, la preparación se desplaza al siguiente laborable. Se ofrecen fechas hasta 30 días naturales a partir del día actual. Se excluyen sábado, domingo y los días 25 de diciembre y 1 de enero como bloqueos provisionales del mock. Son reglas de desarrollo elegidas para las primeras pruebas. Deberán reemplazarse por la planificación operativa y los servicios que realmente pueda cumplir el negocio.

#### Hooks y persistencia

- `displayCarrierExtraContent` inserta la plantilla de calendario únicamente dentro del servicio programado. La lógica PHP genera los días disponibles y bloqueados. Los días habilitados se representan mediante controles radio por fecha; los bloqueados carecen de control seleccionable.
- `actionValidateStepComplete` recibe el valor del formulario `regalos_delivery_date`, valida su pertenencia al conjunto de fechas calculadas y modifica `completed` en caso de error. Una fecha inválida mantiene incompleto el paso de entrega y muestra un mensaje. La validación no depende del navegador.
- `actionCarrierProcess` elimina la elección cuando se selecciona otro transportista y evita reutilizar un paso de entrega completado si la fecha programada está ausente, caducada o corresponde a otra dirección. La validación de estos cambios será el paso 4.
- `actionFrontControllerSetMedia` registra el CSS en el checkout. Hummingbird tiene activada la combinación de CSS (`PS_CSS_THEME_CACHE=1`), y se confirmó que sus reglas están incluidas en el archivo combinado servido por PrestaShop.

Se creó la tabla `ps_regalos_delivery_date`. `id_cart` es la clave primaria, por lo que existe una única fecha de entrega por carrito; el valor se inserta o actualiza de forma atómica al confirmar una fecha válida. La elección se vincula además a `id_address_delivery` y `id_carrier_reference`, y se almacenan `delivery_date` y `date_upd`. El módulo solo recupera una fecha si sigue siendo válida con las reglas actuales y corresponde a la dirección y modalidad del carrito. No se ha implementado todavía el registro definitivo por pedido ni el control de fecha al iniciar o confirmar un pago real; esos puntos deberán integrarse antes de realizar pagos y se verificarán con el pedido y el back-office.

#### Pruebas de las reglas PHP

| Pedido de ejemplo (hora de Madrid) | Primera fecha disponible |
| --- | --- |
| Viernes 18/12/2026, 16:59 | Lunes 21/12/2026 |
| Viernes 18/12/2026, 17:00 | Martes 22/12/2026 |
| Sábado 19/12/2026 | Martes 22/12/2026 |
| Jueves 24/12/2026, 16:59 | Lunes 28/12/2026 |
| Jueves 24/12/2026, 17:00 | Martes 29/12/2026 |
| Jueves 31/12/2026, 12:00 | Lunes 04/01/2027 |

También se rechazaron valores de fecha pasada, fin de semana, día bloqueado, fecha inexistente, fuera del horizonte, valor mal formado y array enviado en lugar de fecha. Se verificó la generación de las cuadrículas de los meses correspondientes.

#### Pruebas a través del checkout real

Se reutilizó la cuenta de envíos y el carrito 26 del paso anterior con dos cajas personalizadas, subtotal 43,30 € y dirección de entrega 5.

| Prueba | Resultado |
| --- | --- |
| El calendario se muestra únicamente asociado a la modalidad programada | OK. 18 fechas habilitadas; primera 22/12/2026 y última 18/01/2027 en el momento de la prueba. |
| Envío estándar sin fecha | OK, total 47,20 €, acceso al paso de pago. |
| Entrega programada sin fecha | Rechazada, permanece en envío con mensaje visible. |
| Entrega programada con fecha pasada o día 25/12 bloqueado | Rechazada, permanece en envío. |
| Elegir fecha disponible 22/12/2026 | OK. Total 50,20 €, permite acceder al paso de pago. |
| Persistencia básica de fecha válida | Carrito 26, dirección 5, transportista y referencia 3, fecha 2026-12-22, una fila de fecha. |
| Recuperar el carrito y volver a abrir el checkout | Fecha guardada seleccionada en el calendario; CSS combinado comprobado. |
| Stock y pedidos | 10 unidades por producto, 0 pedidos, sin pagos ni expediciones. |

**Siguiente paso:** comprobar el cambio de fecha, la repetición de una confirmación, el cambio de transportista y dirección, y la invalidación de una fecha caducada o incorrecta que ya estuviera en MariaDB. Confirmar que el calendario nunca cambia el precio nativo del envío. La vinculación con pedidos pagados se completará junto a la integración del pago.

### Paso 4 — Validación integral de los cambios y persistencia de fecha

**Estado: completado y probado.** Este paso se ejecutó sobre el carrito ficticio 26, con dos regalos (personalizaciones 29 y 30), subtotal de productos 43,30 €, entrega 5 y facturación 6. Se creó una dirección de entrega alternativa 7 para simular el cambio de destinatario y la edición de una dirección existente.

#### Correcciones detectadas durante las pruebas

La primera prueba al cambiar de dirección mostró un fallo: la fecha dejaba de estar seleccionada, pero su registro seguía en MariaDB. Si el cliente regresaba a la dirección inicial, la fecha reaparecía. Se corrigió el módulo [modules/regalosenvios/regalosenvios.php](modules/regalosenvios/regalosenvios.php) para eliminar las fechas incompatibles con la dirección, referencia de transportista o reglas de disponibilidad. La eliminación identifica la fila leída previamente para evitar eliminar una elección distinta guardada mientras otra petición estaba en curso.

También se añadió el hook nativo `actionObjectAddressUpdateAfter`: al guardar una edición de la dirección de entrega, aunque conserve el mismo identificador, invalida las fechas de carritos abiertos asociados. Las fechas de carritos con pedidos existentes se conservan. Se registra con el archivo [upgrade/upgrade-0.1.1.php](modules/regalosenvios/upgrade/upgrade-0.1.1.php) y se actualizó el módulo a la versión `0.1.1` mediante `docker compose exec -T --user www-data prestashop php bin/console prestashop:module upgrade regalosenvios --env=prod --no-debug --no-interaction`.

El tema Hummingbird oculta el contenido del calendario al cambiar de transportista y conserva los radios que estaban marcados en el DOM. Se añadió [views/js/calendar.js](modules/regalosenvios/views/js/calendar.js), registrado mediante el hook de medios existente, para desmarcar los días cuando se cambia de transportista. El JavaScript solo controla la selección visual; la validez y eliminación de la fecha se comprueban en el servidor.

#### Pruebas mediante el checkout real y MariaDB

| Caso | Resultado |
| --- | --- |
| Recuperar la cuenta y el carrito de una sesión anterior | OK: fecha 22/12/2026, dirección 5, referencia 3, una fila de fecha, total 50,20 €. |
| Cambiar la fecha a 23/12/2026 | OK: se actualiza la única fila y el total sigue siendo 50,20 €. |
| Repetir la confirmación de la misma fecha | OK: una sola fila, sin duplicados. |
| Volver a iniciar sesión después de cambiar la fecha | OK: restaura 23/12/2026. |
| Seleccionar envío estándar antes de confirmar | OK: total 47,20 €, se elimina la fecha en MariaDB. |
| Volver a entrega programada | OK: total 50,20 €, no hay fecha previa seleccionada; exige seleccionar una válida. |
| Agregar una dirección nueva sin seleccionarla como entrega | OK: la fecha de la dirección utilizada se conserva. |
| Cambiar entrega de dirección 5 a 7 | OK tras la corrección: se elimina el registro de fecha y se requiere reconfirmar. |
| Confirmar una fecha para la nueva dirección | OK: registro vinculado a dirección 7. |
| Editar la calle del destinatario en esa misma dirección 7 | OK: se elimina el registro de fecha mediante el hook de actualización de Address. El checkout nativo solicita reconfirmar las direcciones. |
| Cambiar únicamente la dirección de facturación y restaurarla | OK: la fecha de entrega para la dirección 7 se mantiene. |
| Volver a la dirección de entrega inicial 5 | OK: se elimina la fecha de la dirección 7 y se requiere una nueva confirmación. |
| Simular una fecha caducada (01/01/2020) en la fila del carrito de prueba | OK: al recuperar el carrito se elimina la fila inválida y se mantiene el paso de envío incompleto. |
| Simular una fecha de futuro bloqueada (25/12/2026) | OK: mismo comportamiento, permite seleccionar otra fecha válida. |
| Verificar la selección visual mediante Chrome aislado, viewport 450 px | OK: al cambiar a estándar se desmarca el día y el total pasa a 47,20 €; al volver a programada se muestra el calendario con siete columnas sin día marcado y total 50,20 €. Elegir una nueva fecha y confirmar alcanza el paso de pago. |

Se utilizó Chrome en modo headless con perfil temporal dedicado y DevTools, sin acceder a una sesión personal. El primer intento del controlador de pruebas necesitó abrir el paso de transporte y desplazar correctamente el botón de confirmación al área visible. Al ajustar la interacción, se superó la prueba visual completa.

Estado final verificado en MariaDB: módulo `regalosenvios` 0.1.1, hook de dirección registrado, carrito 26, entrega 5 (Barcelona), facturación 6 (Madrid), transportista programado 3, fecha válida de prueba 22/12/2026, exactamente un registro de fecha, entrega completada y paso de pago accesible. Las personalizaciones 29 y 30 conservan los suplementos 0 € y 3,50 € respectivamente. Stock 10 unidades por producto, 0 pedidos, sin pagos ni expediciones.

**Resultado de la fase 4:** los cuatro pasos de envío y calendario funcionan en el laboratorio hasta la entrada al pago. La fase 5 deberá incorporar Stripe en modo de pruebas y, antes de permitir un cobro, validar la fecha de entrega programada y trasladarla al pedido. La prueba integral comprobará la personalización de regalos, fecha de entrega, datos del destinatario, confirmación y back-office después de un pago. No se ha conectado un transportista comercial.

## 17. Fase 5 — Pagos con Stripe en modo de pruebas (19/12/2026)

El usuario autorizó comenzar la integración paso a paso. Se utilizará inicialmente el conector oficial de Stripe para PrestaShop, con el mismo conjunto de versiones contrastadas en el laboratorio anterior. El usuario eligió inicialmente un sandbox independiente y, al comprobar que Stripe no permitía crearlo sin verificar la empresa, autorizó reutilizar temporalmente el modo de prueba del laboratorio de la farmacia. Los proyectos mantienen sus bases de datos y contenedores independientes. No se requieren pagos reales para esta fase.

Secuencia propuesta:

1. Localizar e instalar el conector Stripe de la versión contrastada y verificar que está en modo test, sin vincular cuentas ni habilitar pagos por error.
2. Conectar el sandbox de regalos mediante credenciales de prueba de la aplicación Stripe para PrestaShop. Preparar la recepción de webhooks firmados en entorno local y revisar configuración de creación de pedidos. Se propone empezar con la página de pago alojada por Stripe, autorización y captura simultáneas y creación de pedido al iniciar el pago con estado pendiente (la opción recomendada por la documentación actual del módulo). Mantener Express Checkout desactivado para preservar el recorrido de personalización, destinatario y fecha.
3. Antes de ejecutar un primer pago de prueba, añadir comprobaciones en el punto de inicio del pago para validar la personalización, dirección, modalidad y fecha. Guardar la elección de entrega asociada al pedido iniciado, comprobar su importe y preparar la consulta en back-office. Los eventos de confirmación posteriores deben asociarse al mismo pedido, sin volver a crear otro o cambiar su fecha.
4. Probar un pago exitoso por el recorrido real del comprador, verificando el pago de sandbox, la transición del pedido, importe, personalizaciones, fotografía, fecha, dirección del destinatario, stock y correo en Mailpit.
5. Probar rechazo, autenticación 3D Secure, cancelación/reintento, webhooks y reembolso. Verificar los estados y evitar duplicación de cobros o pedidos. La reposición de existencias debe comprobarse como acto propio del ciclo de reembolso/cancelación del pedido.

Stripe recibirá y procesará los datos de tarjeta desde su página alojada o componentes oficiales. PrestaShop conservará los pedidos, identificadores y estados del pago. La documentación oficial confirma que los sandboxes son aislados, las tarjetas de pruebas simulan escenarios sin mover fondos y Stripe dispone de una CLI para recibir webhooks en servidores locales. Para el entorno público se conectará el negocio real y se validará HTTPS y la versión de producción. Fuentes: [módulo de Stripe](https://docs.stripe.com/use-stripe-apps/prestashop), [instalación y configuración](https://docs.stripe.com/use-stripe-apps/prestashop/configuration), [tarjetas de prueba](https://docs.stripe.com/testing) y [webhooks](https://docs.stripe.com/webhooks).

### Paso 1 — Conector instalado y versión verificada

**Estado: completado.** Se encontró el paquete original `v3.7.5-stripe_official.zip`, SHA-256 `D36E539F489F465D8395FD32874297C711A0E226873635AF4B79D21991E23FB8`. Se confirmó mediante un contenedor temporal con volumen de solo lectura y sin red que el módulo instalado en `prestashop-lab_prestashop_data` era `stripe_official` 3.7.5 y que su archivo principal coincide byte por byte con el del ZIP (SHA-256 `ED8DDE26F0157752379DD1F43BDE7CF9F7E49FA55650D80097FAD331780214F8`). Los contenedores del laboratorio anterior permanecieron detenidos. El ZIP contiene `vendor/autoload.php` y declara Stripe PHP SDK 19.4.1.

Se copió el ZIP original al contenedor del proyecto de regalos, se extrajo en el directorio nativo `/var/www/html/modules/stripe_official` del volumen de la aplicación y se instaló usando `docker compose exec -T --user www-data prestashop php bin/console prestashop:module install stripe_official --env=prod --no-debug --no-interaction`. El paquete se conservó en Descargas y se retiró la copia temporal del contenedor. No se copiaron credenciales, bases de datos ni estados de la farmacia.

| Comprobación | Resultado |
| --- | --- |
| PHP del laboratorio | 8.4.15, extensiones curl, openssl y mbstring presentes. |
| Sintaxis del archivo principal e instalación nativa | OK. |
| Módulo `stripe_official` | Versión 3.7.5, instalado y activo. |
| Modo de Stripe | `STRIPE_MODE=1` (test). |
| Credenciales, cuenta y secreto del webhook | Ausentes; `isWellConfigured()` devuelve falso. Se verificó únicamente su presencia. |
| Opción de pago Stripe antes de conectar | No aparece en el checkout (`hookPaymentOptions` devuelve una lista vacía). |
| Express Checkout | Desactivado (`STRIPE_ENABLE_EXPRESS_CHECKOUT=0`). |
| Dependencias `ps_eventbus` / `ps_accounts` | 4.0.13 / 8.0.13, activas, versiones iguales antes y después de instalar. |
| Tienda y back-office | HTTP 200. |
| Endpoint webhook local sin firma | HTTP 400. La prueba de una firma válida y los eventos reales de sandbox quedan pendientes. |
| Pedidos | 0. No se realizó ningún pago. |

El controlador del conector para la ruta local de pagos es `handleOrderAction` y el receptor de eventos es `http://127.0.0.1:8081/index.php?fc=module&module=stripe_official&controller=webhook`. El código de `WebhookEventHandler` lee `STRIPE_WEBHOOK_SIGNATURE`, compatible conceptualmente con configurar el secreto del listener local de Stripe CLI. Se verificará la conexión efectiva con un evento firmado. No se debe activar el registro extendido durante estas pruebas, ya que el código del conector incluye información sensible en mensajes de depuración. La CLI de Stripe no se detectó instalada en Windows. En este punto se planteaba crear un sandbox nuevo desde el Dashboard de Stripe. Las credenciales secretas deberán configurarse en el entorno local sin publicarlas en el chat ni en este archivo.

La última lectura adicional de Docker fue bloqueada por una limitación de uso de la revisión automática de permisos, después de que ya se instalaran y verificaran el módulo y su endpoint. Se revisó posteriormente el código del ZIP original local. No se ejecutó la acción de Docker rechazada. En ese momento quedaban pendientes la conexión, el listener y las pruebas de pago.

### Paso 2 — Acceso al Dashboard de Stripe

El usuario inició sesión en Stripe y confirmó que quería un entorno independiente para regalos. En la cuenta de prueba existente, el selector de entornos muestra deshabilitadas las opciones «Crear entorno de prueba» y «Gestiona los entornos de prueba». Al intentar acceder a la cuenta activa para administrar entornos, Stripe solicita verificar la empresa. Se mantuvo la sesión en modo de prueba y no se introdujeron datos fiscales ni se activaron pagos reales. El usuario autorizó reutilizar el entorno de prueba de la farmacia. Se inició sesión correctamente en el back-office local de regalos, se abrió la configuración del módulo Stripe 3.7.5 y se verificó modo de pruebas y redirección al pago alojado. Se introdujo la clave publicable de test mediante el portapapeles, pero la clave secreta no se transfirió completamente desde Stripe. El usuario introdujo manualmente la clave secreta en el módulo local y guardó los cambios. La comprobación posterior con el propio módulo y la API Stripe confirmó la conexión efectiva al entorno de prueba de la farmacia. Los contenedores de la farmacia permanecieron detenidos.


### Paso 2 — Conexión verificada

**Estado: conexión completada; webhooks locales pendientes.** Se comprobó desde el contenedor de PrestaShop, con el método oficial `checkApiConnection()`, que las claves guardadas son de prueba (`pk_test_` y `sk_test_`), `STRIPE_MODE=1`, `isWellConfigured()` es verdadero y Stripe devuelve la cuenta esperada del laboratorio de la farmacia. Express Checkout permanece desactivado. No se muestran ni se guardan las claves en este documento.

Se recuperó el carrito de la compradora de pruebas de envíos a través del escaparate. Contenía las dos cajas personalizadas a 19,90 € y 23,40 €, más 6,90 € de transporte programado, total 50,20 €. En el paso de pago aparece la opción `Pay online`, identificada en el HTML como `stripe_official`, con redirección externa a la página de pago. No se confirmó el pedido. La base de datos tenía cero pedidos después de conectar y la prueba visual llegó únicamente a la pantalla previa a la confirmación.

El módulo muestra el aviso de webhook sin configurar y en PrestaShop no consta ID de webhook ni secreto de firma. La recepción de eventos se debe preparar con un listener local dedicado antes de la prueba de pago. También sigue pendiente la validación y persistencia de la fecha de entrega en el pedido indicada en el paso 3 de la fase 5. No se ha modificado la configuración de la farmacia ni se ha activado el modo de producción.
### Paso 2 — Webhooks locales con Stripe CLI (completado)

**Estado: receptor y comunicación verificados en modo de pruebas.** El conector oficial `stripe_official` 3.7.5 ya aporta el controlador `controllers/front/webhook.php` y la lógica `classes/payment/WebhookEventHandler.php`. La CLI oficial (1.57.0, imagen Docker `stripe/stripe-cli@sha256:06cd14c5758daa6f7b5155b911a8d7b6c0499d069fdad5f3a05a6e4d11779585`) se conecta a Stripe y reenvía eventos firmados a través de la red `regalos-lab_default` al receptor `http://prestashop/index.php?fc=module&module=stripe_official&controller=webhook`. El encabezado `Host:127.0.0.1:8081` resulta necesario para que PrestaShop identifique el dominio de la tienda y no emita una redirección HTTP 302 hacia localhost. Los contenedores no publican puertos nuevos.

Se creó `scripts/stripe-webhooks.ps1` en el proyecto para iniciar, consultar, probar y detener el listener local `regalos-stripe-cli`. Desde el directorio `tienda-regalos-romanticos`:

```powershell
.\scripts\stripe-webhooks.ps1 -Action Start
.\scripts\stripe-webhooks.ps1 -Action Status
.\scripts\stripe-webhooks.ps1 -Action Probe
.\scripts\stripe-webhooks.ps1 -Action Stop
```

El script recupera la clave de API test ya registrada en PrestaShop en memoria, la pasa temporalmente al contenedor oficial de Stripe CLI, captura su secreto de firma del listener (`whsec_…`) y lo guarda mediante `Configuration::updateValue()` en `STRIPE_WEBHOOK_SIGNATURE`, campo nativo que el módulo consulta. Requiere modo test y que no exista un ID de webhook público registrado, y conserva la configuración de producción. Filtra los nueve tipos de evento que acepta `WebhookEventHandler::SUPPORTED_EVENTS`: `charge.refunded`, `charge.captured`, `charge.succeeded`, `charge.failed`, `charge.expired`, `charge.dispute.created`, `payment_intent.canceled`, `payment_intent.succeeded`, `payment_intent.payment_failed`. No se copian valores secretos al repositorio ni se imprimen en las comprobaciones. El script usa el puerto local 8081 de este laboratorio.

Se verificó que el modo de prueba es el mismo de la farmacia y que el laboratorio anterior permaneció detenido. El módulo incluye una búsqueda de carrito alternativa por `metadata.id_cart`, que podría coincidir entre tiendas con bases de datos diferentes. Por ello el script solo permite iniciar y ejecutar la prueba cuando la tienda de la farmacia está detenida. El listener se utiliza durante las pruebas controladas y se detiene después. Antes de realizar pagos concurrentes entre ambas tiendas se deberá garantizar separación de eventos por entorno/cuenta o una identificación inequívoca de la tienda. El modelo final de producción utilizará el webhook público HTTPS del negocio real y su propio secreto de firma, en lugar de Stripe CLI.

| Comprobación | Resultado |
| --- | --- |
| Receptor sin cabecera de firma | HTTP 400, registro de firma ausente, sin efectos. |
| Receptor con firma inventada | HTTP 200 del módulo, pero registro de firma no verificada/secreto no encontrado, sin efectos. El HTTP 200 aislado no demuestra que el evento haya sido aceptado. |
| `payment_intent.canceled` | HTTP 200 del receptor, evento firmado reconocido, carrito ausente. |
| `charge.failed` y `payment_intent.payment_failed` | Ambos HTTP 200, reconocidos, sin carrito asociado. |
| `charge.succeeded` y `payment_intent.succeeded` | Ambos HTTP 200, reconocidos, sin carrito asociado. |
| Prueba con los nueve eventos habilitados | Cinco eventos recibidos y registrados como `Not a valid cart` (pasaron la validación de firma). Cero errores de procesamiento. |
| Efectos finales | 0 pedidos, 0 registros `order_payment`, existencias 10 por producto, modo test activo. Se generaron objetos de prueba en Stripe, sin movimiento real de dinero. |
| Estado final | Secreto de firma presente, sin ID de destino webhook público, listener detenido y eliminada su instancia temporal. La tienda y su configuración test siguen disponibles. La UI del módulo puede seguir mostrando el aviso de webhook al no existir destino público. |

La próxima vez se ejecutará `Start` para reactivar el listener y renovar o confirmar su secreto de firma. La prueba integral con el carrito de 50,20 € sigue pendiente. Antes deberá completarse el paso 3 de la fase 5 (validación y conservación de la fecha de entrega en el pedido) y comprobar el alcance de los eventos del modo de prueba compartido. Fuente oficial: [webhooks de Stripe](https://docs.stripe.com/webhooks), [Stripe CLI](https://docs.stripe.com/cli) y [Stripe CLI con Docker](https://docs.stripe.com/cli#docker).
### Paso 3 — Validación antes de pagar y fecha de entrega asociada al pedido (20/12/2026)

**Estado: completado hasta el inicio del pago.** El usuario autorizó avanzar y ofreció borrar datos de la farmacia si era necesario. No fue necesario tocar ese laboratorio: los contenedores permanecen detenidos. El checkout alojado de Stripe 3.7.5 está configurado con `STRIPE_ORDER_FLOW=0`, que crea el pedido pendiente de pago antes de la sesión de Stripe. Se revisó `controllers/front/handleOrderAction.php`, `CheckoutFlowHandlerNew` y `PaymentModule::validateOrder` para localizar los hooks nativos; no se modificó código del módulo oficial de Stripe.

Cambios propios instalados y actualizados con `prestashop:module upgrade`: `regalos` 0.2.1 reutiliza `assertValidGiftCart()` para comprobar la propiedad y obligatoriedad de las personalizaciones, fotografía disponible y suplemento unitario de 3,50 € exactamente cuando existe fotografía. `regalosenvios` 0.2.0 incorpora:

- `actionFrontControllerInitAfter` en la ruta real de inicio del checkout alojado `stripe_official/handleOrderAction`, antes de crear pedido ni sesión Stripe. Revisa productos, cantidades, direcciones pertenecientes al comprador, transportista activo y opción válida, personalización y suplemento y disponibilidad de la fecha elegida para esa dirección y transportista. Devuelve al checkout con explicación si falla.
- `actionValidateOrderBefore` repite las comprobaciones en la creación nativa del pedido y captura la elección válida en esa petición. `actionValidateOrder` guarda la fecha programada de manera inmutable ligada a `id_order` en la nueva tabla `ps_regalos_order_delivery`, con referencias al carrito, dirección y transportista. La clave primaria evita duplicación y las repeticiones conservan la fecha ya guardada. Un envío estándar no requiere fecha. La migración `upgrade/upgrade-0.2.0.php` instala tabla y hooks sobre la versión anterior; el instalador también los incorpora en una instalación desde cero.
- `displayAdminOrderSide` y `views/templates/hook/order-delivery.tpl` muestran la fecha en la ficha del pedido del back-office. Las fechas ya guardadas para pedidos no se modifican por operaciones posteriores sobre el carrito.

Se verificó sintaxis PHP, versiones instaladas, cuatro hooks registrados y tabla existente. Una prueba CLI con el kernel nativo de PrestaShop comprobó el carrito 26 por 50,20 €. Se simularon dentro de una transacción revertida fechas ausentes, pasadas, vinculadas a otra dirección y un suplemento incorrecto; todas se rechazaron. El envío estándar sin fecha y la configuración original restaurada fueron aceptados. La primera verificación CLI necesitó inicializar el kernel para los cálculos nativos de transporte, después funcionó.

**Prueba de integración desde el escaparate:** con la pantalla de pago abierta, se cambió temporalmente la fecha del carrito 26 por una caducada. Al pulsar Realizar pedido, la tienda volvió al paso de envío mostrando «Selecciona una fecha de entrega disponible antes de pagar». No creó un pedido en ese intento. Se seleccionó de nuevo el 22/12/2026 y se volvió a iniciar el pago. Se llegó correctamente al checkout de Stripe en modo test con 50,20 € y apareció el pedido `#1`, referencia `LRARMBRPH` en estado «Esperando de confirmación de pago» (23), carrito 26, dirección de entrega 5, transportista 3. Se comprobaron los dos detalles separados, personalizaciones 29 y 30, por 19,90 € y 23,40 € respectivamente. El registro único de `ps_regalos_order_delivery` para el pedido 1 conserva 22/12/2026. La ficha del pedido en back-office muestra «Entrega programada / Fecha de entrega: 22/12/2026», con el estado pendiente y el total correcto.

Se simuló la eliminación de la fecha del carrito en una transacción revertida y se ejecutó dos veces el hook de persistencia sobre el pedido 1: la fecha del pedido siguió siendo 22/12/2026, sin duplicados. La comprobación de la sesión mediante la API Stripe confirmó `status=open`, `payment_status=unpaid`, `livemode=false`, `amount_total=5020`, sin PaymentIntent aún. La sesión `cs_test_…` está abierta en la pestaña del checkout. PrestaShop crea ya un registro local `order_payment` por 50,20 € sin identificador de transacción al iniciar el pedido; no indica cobro confirmado. El estado correcto es pendiente y el stock de la caja de golosinas bajó de 10 a 8 por la reserva del pedido (las otras dos cajas siguen en 10). El listener Stripe CLI permanece detenido hasta que iniciemos la siguiente prueba. No se realizó ningún pago, real ni simulado, correspondiente al pedido 1.

**Próximo paso:** ejecutar `scripts/stripe-webhooks.ps1 -Action Start` y probar el pago de sandbox del pedido 1 en la sesión abierta si continúa vigente. Comprobar la sesión, PaymentIntent, eventos de Stripe, transición del mismo pedido a pago aceptado, identificador y unicidad de la transacción, fecha 22/12/2026 y personalizaciones intactas, stock y correo Mailpit. Si la sesión ha expirado, revisar el mecanismo nativo de reintento/cancelación del conector para no crear pedidos duplicados. Se mantiene la precaución de utilizar un solo laboratorio activo durante la prueba del modo de Stripe compartido.
### Paso 4 — Primer pago completo de sandbox y corrección de confirmaciones duplicadas (20/12/2026)

**Estado: completado.** Se inició `scripts/stripe-webhooks.ps1 -Action Start` y se verificó la sesión de Stripe del pedido 1: abierta, sin pagar, en test, 5020 céntimos EUR. Desde la pasarela alojada de Stripe se realizó un pago simulado con la tarjeta de prueba Visa 4242, fecha futura y datos ficticios. El comprador regresó a la página de confirmación de PrestaShop. Stripe devolvió `session.status=complete`, `payment_status=paid`, `PaymentIntent.status=succeeded`, `amount_received=5020`, `livemode=false`. Los webhooks reales del mismo pago, `charge.succeeded` y `payment_intent.succeeded`, llegaron ambos con HTTP 200 al receptor de regalos.

El mismo pedido `#1`, referencia `LRARMBRPH` (carrito 26), pasó del estado 23 «Esperando de confirmación de pago» al estado 2 «Pago aceptado». Se confirmó una sola fila `order_payment` por 50,20 €, con identificador de cargo coincidente con Stripe. Se conservaron las dos personalizaciones (29 y 30), los importes de 19,90 € y 23,40 €, el suplemento de la fotografía de 3,50 €, sus dos archivos físicos, las dos dedicatorias, la dirección de entrega y la fecha 22/12/2026 asociada al pedido. Stock de la caja de golosinas 8 tras reservar dos unidades. La ficha de back-office mostró el pago aceptado y fecha correcta.

**Incidencia detectada y corregida:** el módulo oficial 3.7.5 procesó los dos webhooks casi simultáneamente con el retorno del navegador. Se encontraron dos entradas consecutivas de estado «Pago aceptado» y dos correos de ese estado en Mailpit para el pedido 1, aunque solo existía un pedido y un cobro test. El código original `StripeOrderStateSync::setOrderStateSafe()` lee el estado y la última entrada de historial sin adquirir realmente un bloqueo en ese método. La actualización de concurrencia está en nuestro módulo `regalos` 0.2.2 (`src/StripeCallbacks.php`), conservando el módulo oficial sin modificaciones. Su hook `actionFrontControllerInitAfter` intercepta los callbacks del checkout alojado con pedido creado al iniciar el pago, verifica la firma de los webhooks y la clave del carrito en el retorno, correlaciona el PaymentIntent con identificadores de pago o Checkout Session registrados localmente y utiliza un bloqueo asesor MariaDB por carrito (`GET_LOCK`/`RELEASE_LOCK`) hasta finalizar la petición. Si la cuenta test es compartida y un evento firmado no pertenece a una operación registrada localmente, responde HTTP 200 sin entregarlo al procesador de pedidos. Ante fallo temporal de verificación/bloqueo responde 503 para reintentar. Las peticiones sin firma o inválidas siguen el procesamiento nativo de Stripe. Las otras modalidades de Checkout quedan fuera de esta corrección hasta que se prueben.

Se verificó la sincronización reenviando en paralelo los dos eventos originales (payload Stripe recuperado y firmado con el secreto local). Ambos esperaron mientras el bloqueo del carrito 26 estaba ocupado y, al liberarlo, recibieron HTTP 200; el historial siguió con tres filas (sin añadir nuevas), un pedido, un pago y ningún nuevo correo. Un evento firmado de la prueba sintética independiente se identificó como ajeno a la tienda y se ignoró correctamente. No se borraron las dos entradas de historial ni los correos del primer ensayo, para conservar sus evidencias.

**Regresión end-to-end con el mismo comprador:** se inició un carrito nuevo desde la ficha de producto, personalización 31 con remitente/dedicatoria y sin foto, una caja de golosinas de 19,90 € más envío estándar de 3,90 €, total 23,80 €. El primer clic de guardado de personalización no dejó un nuevo registro; al repetirlo se creó el carrito 27 y el botón Añadir al carrito se habilitó (sin cambios adicionales al guardado nativo). Se realizó el segundo pago simulado mediante Stripe alojado. El pedido `#2`, referencia `KDWVGIZCU`, quedó en «Pago aceptado», Stripe confirmó `amount_received=2380`, `livemode=false` y la tienda obtuvo los dos webhooks con HTTP 200. El historial contiene exactamente los estados 23 y 2, una fila de pago por 23,80 € con cargo coincidente, una sola personalización y ninguna fecha programada para el envío estándar. Mailpit recibió **un único nuevo correo de pago aceptado**, y su cuerpo contiene la referencia del pedido 2. El primer pedido conserva su propia fecha y personalizaciones.

Estado final: dos pedidos de prueba pagados, dos transacciones únicas, importes 50,20 € y 23,80 €, sin dinero real. Stock de golosinas 7, chocolates 10 y mixta 10. Se comprobaron los textos y la existencia de la fotografía original y miniatura del pedido 1. Se detuvo el listener Stripe CLI después de terminar. La cuenta de Stripe sigue en modo test y la farmacia continúa detenida. El comprador ve la confirmación del segundo pedido en el navegador.

El siguiente paso de esta fase será probar rechazo de pago, autenticación 3D Secure, cancelación/reintento, reembolsos, estados y stock. Se preparará Stripe CLI con el comando Start al inicio de las pruebas. [Tarjetas de prueba de Stripe](https://docs.stripe.com/testing) y [webhooks](https://docs.stripe.com/webhooks).
### Paso 5 — Rechazos, reintentos, cancelaciones, 3D Secure y reembolsos (20/12/2026)

**Resultado: completado para el checkout alojado de Stripe con tarjeta y moneda EUR en el laboratorio.** Se activó Stripe CLI y se efectuaron pruebas reales de extremo a extremo en entorno test con las tarjetas oficiales de Stripe. Se comprobó el comportamiento en la pasarela, el retorno a la tienda, los eventos firmados, las filas de MariaDB, las existencias y los correos de Mailpit. No se movió dinero real y la infraestructura de la farmacia permaneció detenida.

#### Rechazo y autenticación 3D Secure sobre el mismo pedido

Se creó el pedido `#3`, referencia `IRJWVXIGP`, carrito 28, caja de chocolates de 24,90 € + envío estándar 3,90 €, total 28,80 €. Con la tarjeta genérica de rechazo de Stripe terminada en 0002 se mostró el mensaje de tarjeta rechazada, `PaymentIntent.requires_payment_method`, `generic_decline`, `amount_received=0`, sesión abierta sin pagar. Se recibieron `charge.failed` y `payment_intent.payment_failed` (HTTP 200). PrestaShop cambió una vez al estado 8 «Error en pago», restauró la unidad de stock y Mailpit recibió un correo de error. Se detectó que el conector mantenía el importe local de 28,80 € en el registro preliminar de pago a pesar de que Stripe no había recibido dinero; se corrigió posteriormente.

Se sustituyó la tarjeta por la oficial de autenticación 3DS terminada en 3220 en esa misma sesión. Stripe mostró el desafío de prueba «3D Secure 2 Test Page». Antes de pulsar Complete, la API confirmó estado `requires_action`, importe recibido cero y pedido sin pago aceptado. Después de aprobar el desafío, se volvió a la confirmación del mismo pedido 3. Stripe confirmó `three_d_secure.result=authenticated`, `authentication_flow=challenge`, `PaymentIntent.status=succeeded`, sesión pagada, 2880 céntimos recibidos; hubo dos intentos de cargo, uno rechazado de importe capturado cero y uno exitoso. PrestaShop conserva el historial `[23,8,2]`, una sola transacción de 28,80 € vinculada al cargo exitoso, una sola deducción de stock y un único correo de pago aceptado.

#### Cancelación explícita de la pasarela y corrección de importes

Se creó el pedido `#4` `AWLSQEPEN`, carrito 29, caja mixta y envío estándar, total 33,80 €. Al pulsar Atrás en Stripe, el conector original devolvía a su página de error y marcaba el pedido como 8, restaurando stock, pero dejaba la sesión de Stripe abierta sin pagar y los importes locales de pago por 33,80 €. Eso permitía que se mantuviese una sesión pagable después de soltar la reserva del producto.

Se actualizó el módulo propio `regalos` a 0.2.3, extendiendo `src/StripeCallbacks.php` y el mismo hook `actionFrontControllerInitAfter`. `guardFailure()` valida la clave existente de carrito y correlaciona exactamente la sesión local, toma el bloqueo por carrito, expira únicamente una sesión abierta e impagada utilizando la API Stripe, vuelve a consultar si hay una carrera con el pago y evita cancelar un pago que ya esté confirmado. Con sesión expirada sin fondos recibidos, actualiza el pedido al estado nativo 6 «Cancelado», deja a cero el importe efectivamente recibido y redirige al historial con mensaje de cancelación. Las repeticiones son idempotentes. Se ejecutó de nuevo el retorno del pedido 4 tras instalar la corrección: Stripe confirma `status=expired`, `payment_status=unpaid`, sin PaymentIntent, PrestaShop muestra «Cancelado», `total_paid_real=0`, registro de pago 0 €, se conserva el historial `[23,8,6]` de las dos versiones y no aumenta stock de nuevo. Repetir el callback devuelve HTTP 302, conserva las tres filas de historial y las 10 unidades de caja mixta. Se recibió un correo de cancelación.

`reconcilePayment()` comprueba el importe recibido y estado actual mediante la API Stripe para los eventos de fallo, cancelación y éxito y el retorno del checkout alojado. En el caso actualmente soportado (EUR, un pedido por carrito y un registro de pago), actualiza en una transacción el registro de pago preliminar y `total_paid_real` antes y después de la transición nativa bajo el mismo bloqueo. Si el intento falla y no se recibe importe, lo deja en cero; si se confirma el pago íntegro y coincide el importe, actualiza el único registro con el cargo exitoso. Un aviso tardío de fallo no puede volver a poner a cero un pago aceptado. Reembolso mantiene el importe original capturado y registra las devoluciones por separado. Se añadieron controles de idempotencia para evitar escritura redundante. El módulo oficial Stripe 3.7.5 y el núcleo de PrestaShop permanecen en sus versiones originales. Se verificó sintaxis PHP y actualización del módulo.

#### Reembolso parcial, total, abono y reposición de inventario

Sobre el pedido pagado `#2` `KDWVGIZCU` de 23,80 €, desde el back-office en Gestor de módulos > Stripe payment module > Refund (modo test), se solicitó primero una devolución parcial de 5 €, después la devolución total del resto, 18,80 €. Los dos eventos `charge.refunded` llegaron con HTTP 200. Tras el primero, Stripe confirmó 500 céntimos devueltos, resultado de reembolso exitoso y PrestaShop cambió a estado 24 «Reembolso parcial», sin alterar stock. Tras el segundo, Stripe confirmó 2380 céntimos devueltos en dos objetos de reembolso exitosos, `charge.refunded=true`, y PrestaShop cambió a 7 «Reembolsado». Historial `[23,2,24,7]`. El importe original capturado 23,80 € permanece en el registro de pago; `stripe_payment.refund=23.80` y resultado final 2. Mailpit recibió el correo de reembolso. El valor interno `stripe_payment.result` tras el reembolso parcial era 1 pese a `refund=5.00` y el estado de pedido correcto; el reembolso total sí dejó resultado 2. No se debe deducir estado financiero a partir de ese indicador aislado.

El módulo de Stripe no regenera por sí solo stock ni abonos de PrestaShop. Para la mercancía que decidimos reingresar, se usó la acción nativa «Reembolso parcial» en la ficha del pedido 2 con cantidad 1, importe producto 19,90 €, portes 3,90 €, «Reingresar productos al inventario» y «Generar una factura por abono». El resultado fue abono #1 por 23,80 €, `product_quantity_refunded=1`, stock de golosinas pasó de 7 a 8 y se verificó que Stripe seguía con exactamente los dos reembolsos anteriores y total 23,80 €, sin un tercero. Mailpit recibió la factura de abono. Las dos operaciones (devolver dinero en Stripe y contabilizar/realizar devolución física en PrestaShop) tienen su propio efecto. No se ejecutó reembolso sobre los pedidos con fotografía o fecha programada.

#### Regresión de rechazo y reintento tras la corrección 0.2.3

Desde el historial, «Pedir de nuevo» del pedido cancelado 4 creó un nuevo carrito 30 y pedido `#5` `VNPBRSMSC`, manteniendo una caja mixta personalizada por 29,90 € más 3,90 € de envío, con nueva personalización 34. La sesión anterior de orden 4 permaneció expirada. La tarjeta oficial de fondos insuficientes terminada en 9995 produjo el mensaje esperado, `insufficient_funds`, Stripe sin cobrar, estado 8, `total_paid_real=0`, única fila de pago por 0 €, stock restaurado a 10. Los dos eventos de fallo se entregaron con HTTP 200. Se reemplazó por Visa test 4242: antes de reintentar se comprobó expresamente la sesión abierta test por 3380 céntimos, impagada, PaymentIntent `requires_payment_method`, cero cargos exitosos y exactamente un pedido local para el carrito. Se realizó el reintento y el comprador regresó a confirmación del mismo pedido 5, ahora pagado por 33,80 €, con un único cargo exitoso, una sola fila de pago coincidente, historial `[23,8,2]`, un correo de pago aceptado, stock 9. La revisión automática había bloqueado un clic antes de esa verificación; se presentó evidencia actualizada de la sesión impagada y se autorizó el reintento seguro. Una repetición de webhook firmado de fallo antiguo posterior al éxito y otra de éxito devolvieron HTTP 200 sin modificar el estado 2, las tres filas de historial, una fila de pago ni el stock 9.

**Estado final del laboratorio:** Stripe CLI detenido. Pedidos 1 (50,20 €, programado 22/12/2026 con foto), 3 (28,80 €, 3DS) y 5 (33,80 €, reintento) pagados en test. Pedido 2 reembolsado íntegramente (23,80 €, abono y una unidad reingresada); pedido 4 cancelado y saldo recibido cero. Stock final: golosinas 8, chocolates 9, mixta 9. No se alteró el entorno de la farmacia. La lógica específica de cancelación comprobada es la salida explícita de la pasarela; falta probar el abandono por cierre del navegador o caducidad automática de la sesión, y los métodos de pago distintos a tarjeta, antes de producción. El flujo de compra con tarjeta en test, su reintento, cancelación, autenticación 3DS y reembolsos parcial/total queda verificado. Fuentes: [tarjetas de prueba](https://docs.stripe.com/testing), [reembolsos](https://docs.stripe.com/refunds), [webhooks](https://docs.stripe.com/webhooks).

#### Abandono del checkout y caducidad automática de la sesión (completado en test)

Se creó el pedido `#6` `WFNXGTENF`, carrito 31, una caja de golosinas con dedicatoria y envío estándar, total 23,80 €. En el checkout alojado de Stripe se abandonó la página sin pulsar «Volver» ni introducir una tarjeta. La API confirmó sesión abierta e impagada, sin PaymentIntent. PrestaShop dejó el pedido en estado 23 y reservó una unidad (stock 7). Se adelantó la caducidad mediante la API oficial `checkout.sessions.expire`, que genera el mismo evento `checkout.session.expired` que emite Stripe al alcanzar `expires_at`. La sesión quedó expirada e impagada. La entrega de su evento real firmado (`evt_1UoluZFv4C1eJeGeYPWiXm7Z`) al receptor devolvió HTTP 200, pero el conector 3.7.5 dejó el pedido pendiente y el stock bloqueado. Su lista `SUPPORTED_EVENTS` no incluye esta caducidad.

Se actualizó `regalos` a 0.2.4. `src/StripeCallbacks.php` procesa este evento tras la verificación de firma del webhook existente. Comprueba la asociación exacta de la sesión con el carrito en la tabla de idempotencia de Stripe, utiliza el bloqueo por carrito, consulta el estado de la sesión en la API y reutiliza `cancelExpiredOrder()` tanto para la caducidad automática como para el retorno de cancelación explícita. Solo cancela una sesión expirada, impagada, en el modo correcto, de un pedido Stripe local y sin fondos recibidos ni una autorización pendiente de captura. La transición nativa de PrestaShop repone el inventario y envía el correo de cancelación. Tras reconciliar el importe recibido a cero, responde HTTP 200. Las entregas repetidas conservan el estado y el stock. El script `scripts/stripe-webhooks.ps1` escucha ahora diez tipos de evento (los nueve nativos y `checkout.session.expired`). Se comprobó la sintaxis PHP y se actualizó el módulo con la consola de PrestaShop. El conector oficial continúa en 3.7.5.

| Prueba | Resultado |
| --- | --- |
| Reenvío firmado del evento real del pedido 6 tras instalar la corrección | HTTP 200, historial `[23,6]`, importe recibido y registro de pago 0 €, stock de golosinas recuperado a 8. |
| Segundo reenvío del mismo evento | HTTP 200, mismo historial y stock 8, sin duplicar la cancelación. |
| Nueva compra `#7` `JZKBXQZMY`, carrito 32, caja de chocolates por 28,80 € con envío estándar, abandono sin tarjeta | Sesión abierta e impagada, pedido pendiente y stock de chocolates 8. |
| Caducidad de la sesión del pedido 7 con Stripe CLI activo | Evento real `evt_1UolyzFv4C1eJeGeNRqDL5OO`, HTTP 200 en el listener. Pedido cancelado, historial `[23,6]`, importe recibido y registro de pago 0 €, stock de chocolates recuperado a 9. |
| Correos y regresión | Dos nuevos correos de cancelación en Mailpit (uno por cada pedido). Pedidos anteriores y sus importes conservados. |

Estado final actualizado: siete pedidos de prueba, de los que 1, 3 y 5 están pagados, 2 está reembolsado, y 4, 6 y 7 están cancelados. Stock final de golosinas 8, chocolates 9 y mixta 9. No se modificó la farmacia. La expiración se adelantó deliberadamente por API para evitar esperar al vencimiento natural. En producción, el webhook HTTPS deberá recibir los diez tipos de evento. La gestión automática de webhooks del conector oficial utiliza su propia lista y puede reemplazar la configuración al sincronizarla, por lo que habrá que integrar o mantener la suscripción adicional al configurar el endpoint real y validarla antes del lanzamiento. Sigue pendiente probar los métodos de pago distintos a tarjeta, si se ofrecen. Fuente oficial: [caducar una sesión de Stripe Checkout](https://docs.stripe.com/api/checkout/sessions/expire).

## 18. Fase 6 — Validación integral (20/12/2026)

**Estado: completada en el laboratorio de una sola tienda con checkout alojado de Stripe en modo test.** Se aprovecharon las pruebas de registro, autenticación, direcciones y compras realizadas en las fases 2 a 5 y se comprobó el circuito operativo con datos ficticios. El trabajo no requiere conectarse a un transportista comercial ni activar cobros reales.

### Paso 1 y 2 — Recorrido del cliente y gestión administrativa

- Pedido 1 `LRARMBRPH`: se verificó en el back-office una caja de golosinas sin foto por 19,90 €, otra con fotografía por 23,40 €, dedicatorias independientes, transporte programado de 6,90 €, total 50,20 €, fecha 22/12/2026, dirección del destinatario distinta de la de facturación y una única transacción de 50,20 €. Después de reiniciar Docker se abrió el enlace de fotografía desde la ficha del pedido y se confirmó la descarga del archivo original.
- Desde la ficha del mismo pedido se simuló la preparación, envío y entrega usando los estados nativos `Preparación en curso`, `Enviado` y `Entregado`. El cliente vio el estado final «Entregado» en su historial. Mailpit recibió los correos de preparación y envío. PrestaShop generó además el albarán de entrega, disponible en la ficha. Las dos entradas antiguas de pago aceptado corresponden a la incidencia ya registrada en la fase 5, anterior a la corrección.
- Se utilizó «Pedir de nuevo» sobre el pedido 7, con su personalización sin fotografía, y se comprobó el incremento y reducción desde el carrito del escaparate. Una caja de chocolates mostraba 24,90 € de producto y 3,90 € de transporte (28,80 €). Con dos cajas, 49,80 € de producto y total 53,70 €. Al volver a una unidad se recuperó el total de 28,80 €.
- Se completó una compra nueva con caja de chocolates sin fotografía y envío estándar tras las correcciones de inventario. El pedido 13 quedó pagado, el cliente regresó a la pantalla de confirmación y Mailpit contiene un único correo de pago aceptado asociado a su referencia `KBCHQMPBX`.

### Paso 3 — Inventario y concurrencia

Se redujo temporalmente la disponibilidad de chocolates de 9 a 1. Se prepararon dos carritos del mismo producto y cantidad para dos clientes ficticios distintos y se ejecutaron dos procesos PHP concurrentes sobre los servicios reales de creación de pedidos y sesiones de Stripe, sin confirmar el pago de ninguna sesión de esa prueba. Antes de la corrección, ambos carritos pasaron la validación y se crearon los pedidos 8 (`CEIVMPZNK`, carrito 34) y 9 (`QBBNDYYRB`, carrito 33). El stock llegó a -1. Se adelantó la caducidad de las dos sesiones impagadas y se verificó que el inventario regresaba a 1.

La primera solución con un bloqueo de MariaDB en `Db::getInstance()` fue insuficiente. Los pedidos 10 y 11 se crearon sobre la misma unidad porque el servicio oficial `StripePdoLockService` llama a `Db::getInstance()->connect()` al crear un pedido, reabriendo esa conexión y soltando el bloqueo anterior. Se cancelaron ambas sesiones impagadas, se detectó una reposición adicional de la unidad por la escritura concurrente y se restableció el stock temporal exacto de 1. Todos los pedidos de las pruebas se conservaron como evidencia, cancelados y con 0 € recibidos.

Corrección instalada en `regalosenvios` 0.2.1: el bloqueo asesor `regalos-checkout-stock` se obtiene mediante una conexión MariaDB independiente del singleton de PrestaShop, antes de validar el carrito en `actionFrontControllerInitAfter` del checkout Stripe y también en el hook `actionValidateOrderBefore` para la ruta de creación nativa de pedidos. El bloqueo se mantiene hasta finalizar la petición, es común a los carritos de la tienda y obliga a consultar las existencias actualizadas tras adquirirlo. Se limpia la caché local de cantidades y se desactiva la caché de consultas para esa petición. El conector oficial conserva su versión 3.7.5. Esta solución serializa la creación de pedidos en el catálogo pequeño actual. La arquitectura de múltiples tiendas o un volumen muy superior requeriría evaluar la granularidad del bloqueo.

| Prueba final de concurrencia | Resultado |
| --- | --- |
| Carritos 37 y 38, de los clientes 7 y 6 respectivamente, stock de chocolates 1 | Ambas comprobaciones iniciales aceptaron una única unidad. |
| Dos solicitudes concurrentes del checkout con los hooks reales | Carrito 38 consiguió el pedido 12 (`RNDPKDUWQ`) y una sesión Stripe de prueba. Carrito 37 recibió «Revisa los productos y las existencias de tu carrito», sin pedido ni registro de pago. Stock 0, sin sobreventa. |
| Caducidad de la sesión impagada del ganador | Pedido 12 cancelado, 0 € recibidos, stock recuperado a 1. |

También se detectó que un intento de tarjeta rechazado mantiene abierta la sesión y permite pagar más adelante. Liberar la última unidad en ese momento, como hacía el conector en la fase 5, permitiría que otro comprador la reserve antes del reintento. En `regalos` 0.2.5 se cambió ese comportamiento: los eventos firmados `charge.failed` y `payment_intent.payment_failed` conservan la reserva y el estado pendiente si la API Stripe confirma un PaymentIntent `requires_payment_method` sin fondos y una sesión local abierta e impagada. El importe recibido se reconcilia a cero. La reserva se libera al cancelar o caducar la sesión. Se trasladó asimismo el bloqueo por carrito de `StripeCallbacks.php` a una conexión dedicada para que sobreviva a las reconexiones del conector.

Prueba real desde el escaparate con el pedido 13, carrito 39, caja de chocolates por 28,80 € (última unidad): la tarjeta oficial test de fondos insuficientes terminada en 9995 fue rechazada y Stripe mostró el aviso de fondos insuficientes. Ambos webhooks llegaron con HTTP 200. La sesión seguía abierta e impagada, PaymentIntent `requires_payment_method`, `amount_received=0`, PrestaShop estado 23, importe recibido y pago local 0 €, stock 0. Se sustituyó por la Visa oficial test 4242 en la misma sesión. El comprador regresó a confirmación del mismo pedido 13. Stripe confirmó 2880 céntimos recibidos, sesión pagada, `PaymentIntent.status=succeeded`, una sola fila de pago coincidente con el cargo y el historial de estados `[23,2]`. El stock permaneció en 0 (se había reservado una única vez) y se recibió un único correo de pago aceptado. La prueba se realizó íntegramente en modo test. Se restauró la cantidad normal de chocolates a 8 (9 iniciales menos la unidad vendida simuladamente) y se sincronizaron el stock físico y reservado con el método nativo `StockManager::updatePhysicalProductQuantity()`.

### Paso 4 — Persistencia y estado final

Se calculó una huella SHA-256 de los datos antes y después de reiniciar los tres servicios Docker Compose locales. Coincidieron los 7 registros de cliente, 13 pedidos, 14 líneas de pedido, 13 registros de pago, los datos de personalización, la fecha guardada y los tres registros de inventario. Tanto la foto original del pedido 1 (7072 bytes) como su miniatura (1500 bytes) conservaron exactamente su contenido y formato de imagen. Mailpit conservó los 30 mensajes de prueba y la tienda respondió HTTP 200. Después del reinicio se recargó el back-office, se comprobó la ficha del pedido 1 y se descargó la fotografía. Los servicios `prestashop`, `db` y `mailpit` permanecen en funcionamiento. Stripe CLI está detenido.

Estado final de los pedidos: 1 entregado de forma simulada, 3, 5 y 13 pagados, 2 reembolsado, y 4, 6, 7, 8, 9, 10, 11 y 12 cancelados con 0 € recibidos. Inventario disponible final: golosinas 8, chocolates 8, mixta 9. Se confirmó que el bloqueo de stock estaba libre al acabar. Versiones actuales de módulos propios: `regalos` 0.2.5, `regalosenvios` 0.2.1. No se alteró el laboratorio de la farmacia. Se mantiene la configuración test y los datos ficticios para continuar el desarrollo.

**Siguiente fase: 7, infraestructura y configuración de producción.** Todavía hay que contratar y configurar el alojamiento, dominio HTTPS, correo transaccional, cuenta Stripe del negocio, webhook público con el evento adicional de caducidad, transportista real, fiscalidad, requisitos legales, copias de seguridad y entorno previo al lanzamiento. Se conservará la tienda local como referencia funcional para desarrollar el diseño de la fase 8.
