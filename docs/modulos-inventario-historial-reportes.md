# Puesta en marcha de inventario, historial y reportes

## 1. Preparar la base de datos existente

1. Haga un respaldo de `vitasalud_db`.
2. Las definiciones de `inventario` y `ordenes_aplicacion` están al final de [vitasalud_db.sql](../vitasalud_db.sql); no se usa un segundo archivo SQL ni se crea otra base.
3. Como `vitasalud_db` ya está creada, no vuelva a importar el volcado completo sobre datos existentes: contiene tablas y registros iniciales. En phpMyAdmin seleccione `vitasalud_db` y ejecute los bloques de inventario y farmacia del final del archivo, incluyendo el `ALTER TABLE inventario` de compatibilidad para instalaciones que ya tenían la tabla antigua (`id`, `nombre`, `stock`, `unidad`).
4. La estructura de entradas de suministros está al final de [vitasalud_db.sql](../vitasalud_db.sql). Para una base existente, ejecute únicamente ese bloque SQL desde phpMyAdmin; no reimporte el volcado completo. El bloque ajusta el stock a dos decimales y crea el registro de entradas y su detalle. El ID del usuario se conserva como referencia sin clave foránea para ser compatible con instalaciones donde `usuarios.id` tiene otra definición.
5. Las recetas existentes continúan almacenándose en `recetas`; cada orden para aplicar en clínica se vincula al historial de la consulta.
6. Cree los productos desde **Inventario y farmacia**; nacen con stock cero y no se pueden editar desde el módulo. Para compras use **Registrar entrada**: puede agregar varios productos, indicar factura, proveedor y comentario; el sistema guarda el historial y aumenta el stock de forma atómica. Use **Ver / PDF** en las entradas recientes para imprimir o guardar el reporte como PDF desde el navegador. Las existencias cambian mediante entradas registradas o despachos.

## 2. Flujo de atención y despacho

1. Enfermería inicia sesión y abre **Inventario y farmacia** para dar de alta medicamentos, sueros e insumos con su unidad y nivel mínimo.
2. El médico atiende una cita de su cola, registra motivo, diagnóstico y tratamiento y, si aplica, selecciona productos y cantidades.
3. Al guardar, la consulta se registra en el historial y cada producto clínico queda pendiente; todavía no se descuenta stock.
4. Enfermería abre el módulo de inventario y pulsa **Despachar / aplicar**. La orden y el producto se bloquean dentro de una transacción, se valida la existencia y se descuenta una sola vez.
5. Si el stock no alcanza, el sistema conserva la orden pendiente y no permite un saldo negativo. Los pedidos pendientes se consideran al validar nuevas indicaciones.

## 3. Historial clínico y documentos

- En la pantalla del médico, **Historial completo** presenta diagnósticos, tratamiento, signos vitales de cada consulta, recetas y órdenes de aplicación.
- El rol Administrador dispone de expedientes recientes y acceso a sus historiales desde **Reportes administrativos**.
- Al finalizar una consulta se abre su resumen listo para imprimir o guardar como PDF. También se puede imprimir desde cada registro histórico.

## 4. Acciones HTTP disponibles

- `inventario`, `guardar_producto`, `registrar_entrada_inventario`, `imprimir_entrada_inventario`, `despachar_producto`
- `historial&paciente_id=<id>`
- `imprimir_consulta&cita_id=<id>`
- `reportes` (solo Administrador)

Las operaciones que modifican inventario o finalizan una consulta usan token CSRF. Las vistas escapan los datos dinámicos antes de mostrarlos.

## Recuperación de administrador y contraseñas

1. En una base ya instalada, ejecute también desde el final de [vitasalud_db.sql](../vitasalud_db.sql) el bloque que crea `configuracion_sistema` y su fila `administrador_inicial_creado`.
2. Desde este equipo, abra `http://localhost/vitasalud/public/index.php?action=crear_administrador_inicial`. La opción ya no aparece en la pantalla de login.
3. Cree una cuenta nueva con contraseña de al menos 8 caracteres. La operación se guarda con hash seguro y el indicador se cierra en la misma transacción; no puede repetirse desde la aplicación.
4. Inicie sesión con esa cuenta y abra **Usuarios y contraseñas** para crear cuentas, actualizar nombres o establecer contraseñas nuevas. No se muestran ni se recuperan las contraseñas anteriores.
5. El login valida contraseñas con `password_verify`; no hay contraseña universal temporal.

La creación inicial se restringe a conexiones `localhost`/`127.0.0.1` y exige CSRF. No habilite la recuperación exponiéndola directamente a la red pública.
Desde **Usuarios y contraseñas**, las cuentas se pueden desactivar o reactivar sin borrar su historial. No se permite desactivar la cuenta propia ni al último administrador activo.
Las contraseñas nuevas deben tener al menos 8 caracteres. El esquema actualizado y la instrucción para bases ya instaladas están en [vitasalud_db.sql](../vitasalud_db.sql). Ejecute únicamente la instrucción de actualización comentada allí; no reimporte el volcado completo sobre una base existente. La contraseña se guarda como hash y la longitud mínima se valida en la aplicación antes de almacenarla.
Al registrar un paciente, el sistema asigna el siguiente número consecutivo al mayor sufijo numérico encontrado entre los expedientes existentes, incluyendo expedientes agregados manualmente.

## 5. Comprobación manual

1. Inicie sesión como Enfermería; cree un producto con stock 2 y mínimo 2.
2. Inicie sesión como médico, atienda una cita asignada y ordene 1 unidad del producto.
3. Compruebe que el panel de inventario muestra la orden pendiente y que el stock permanece en 2.
4. Despache la orden: el stock debe quedar en 1. Intente repetir el despacho; no debe descontarse otra unidad.
5. Revise el historial clínico y use la vista de impresión. En el rol Administrador, confirme el conteo diario, el total por médico y la alerta de stock bajo.
