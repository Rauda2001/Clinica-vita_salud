# Puesta en marcha de inventario, historial y reportes

## 1. Preparar la base de datos existente

1. Haga un respaldo de `vitasalud_db`.
2. Las definiciones de `inventario` y `ordenes_aplicacion` están al final de [vitasalud_db.sql](../vitasalud_db.sql); no se usa un segundo archivo SQL ni se crea otra base.
3. Como `vitasalud_db` ya está creada, no vuelva a importar el volcado completo sobre datos existentes: contiene tablas y registros iniciales. En phpMyAdmin seleccione `vitasalud_db` y ejecute los bloques de inventario y farmacia del final del archivo, incluyendo el `ALTER TABLE inventario` de compatibilidad para instalaciones que ya tenían la tabla antigua (`id`, `nombre`, `stock`, `unidad`).
4. Las tablas de ingresos y salidas de suministros están al final de [vitasalud_db.sql](../vitasalud_db.sql). Para una base existente, cree las tablas `salidas_inventario` y `detalle_salidas_inventario` y sus índices/autoincrementos con esos bloques; no reimporte el volcado completo. Actualice también el estado de las órdenes con `ALTER TABLE ordenes_aplicacion MODIFY estado ENUM('Pendiente','Aplicada','Despachado') NOT NULL DEFAULT 'Pendiente';`. `Despachado` se conserva para el historial previo; las nuevas aplicaciones quedan como `Aplicada`. Los IDs del usuario se conservan como referencia sin clave foránea para mantener compatibilidad con instalaciones donde `usuarios.id` tiene otra definición.
5. Las recetas existentes continúan almacenándose en `recetas`; cada orden para aplicar en clínica se vincula al historial de la consulta.
6. **Inventario y farmacia** está disponible para Enfermería, no para el Administrador. Incluye **Crear nuevo producto**, **Revisar inventario**, **Crear ingreso de productos** y **Salida de inventario**. Los productos nacen con stock cero y no se pueden editar desde el módulo. Ingresos y salidas guardan un historial correlativo, responsable y fecha; ambos permiten navegar registros y abrir su comprobante **Ver / PDF**. Las salidas requieren motivo/observación, guardan el detalle y descuentan el stock en una transacción, sin permitir existencias negativas.
7. Para habilitar la edición de consultas en una base existente, ejecute una sola vez en phpMyAdmin:
   ```sql
   ALTER TABLE historial_clinico
       ADD COLUMN fecha_edicion DATETIME NULL DEFAULT NULL,
       ADD COLUMN cita_seguimiento_id INT NULL DEFAULT NULL,
       ADD INDEX idx_historial_cita_seguimiento (cita_seguimiento_id);
   ```
   Esta modificación no elimina datos. La fecha de edición registra cambios posteriores; el vínculo de seguimiento permite actualizar o cancelar la cita correcta al editar la consulta.

## 2. Flujo de atención, aplicación y descarga

1. Enfermería inicia sesión y abre **Inventario y farmacia** para dar de alta medicamentos, sueros e insumos con su unidad y nivel mínimo.
2. El médico atiende una cita de su cola, registra motivo, diagnóstico y tratamiento y, si aplica, selecciona productos y cantidades.
3. Al guardar, la consulta se registra en el historial y cada producto clínico queda pendiente; todavía no se descuenta stock.
4. Enfermería marca la orden como **Aplicada** desde la alerta o desde pendientes. Se registra usuario y fecha/hora, sin modificar el stock.
5. Enfermería registra el consumo por separado en **Salida de inventario**, eligiendo productos/cantidades y agregando una referencia como paciente o sala. En esa operación se valida y descuenta el stock de forma atómica; si no alcanza, la salida completa se cancela y no se permite un saldo negativo.

## 3. Historial clínico y documentos

- En la pantalla del médico, **Historial completo** presenta diagnósticos, tratamiento, signos vitales de cada consulta, recetas y órdenes de aplicación.
- El menú lateral del médico incluye **Consultas atendidas hoy** debajo de **Panel Principal**. Desde esa pantalla o el historial clínico, el médico puede editar sus propias consultas finalizadas; los cambios actualizan el mismo registro y la cita permanece **Atendida**. Las órdenes pendientes se pueden modificar, pero las aplicaciones ya ejecutadas por Enfermería se conservan.
- El rol Administrador dispone de expedientes recientes y acceso a sus historiales desde **Reportes administrativos**.
- Al finalizar una consulta se abre su resumen listo para imprimir o guardar como PDF. También se puede imprimir desde cada registro histórico.

## 4. Acciones HTTP disponibles

- `inventario`, `guardar_producto`, `registrar_entrada_inventario`, `imprimir_entrada_inventario`, `registrar_salida_inventario`, `imprimir_salida_inventario`, `imprimir_inventario_bajo`, `despachar_producto`
- `historial&paciente_id=<id>`
- `imprimir_consulta&cita_id=<id>`
- `reportes` (solo Administrador)

Las operaciones que modifican inventario o finalizan una consulta usan token CSRF. Las vistas escapan los datos dinámicos antes de mostrarlos.

## Usuarios y contraseñas

Las cuentas se administran desde **Usuarios y contraseñas** después de iniciar sesión con una cuenta autorizada. Desde allí se pueden crear cuentas, actualizar nombres, cambiar contraseñas y desactivar o reactivar usuarios sin borrar su historial. No se permite desactivar la cuenta propia ni al último administrador activo, y no se muestran ni se recuperan las contraseñas anteriores.
Las contraseñas nuevas deben tener al menos 8 caracteres. El esquema actualizado y la instrucción para bases ya instaladas están en [vitasalud_db.sql](../vitasalud_db.sql). Ejecute únicamente la instrucción de actualización comentada allí; no reimporte el volcado completo sobre una base existente. La contraseña se guarda como hash y la longitud mínima se valida en la aplicación antes de almacenarla.
Al registrar un paciente, el sistema asigna el siguiente número consecutivo al mayor sufijo numérico encontrado entre los expedientes existentes, incluyendo expedientes agregados manualmente.

## 5. Comprobación manual

1. Inicie sesión como Enfermería; cree un producto con stock 2 y mínimo 2.
2. Inicie sesión como médico, atienda una cita asignada y ordene 1 unidad del producto.
3. Compruebe que el panel de inventario muestra la orden pendiente y que el stock permanece en 2.
4. Marque la orden como aplicada: el estado cambia y registra usuario/fecha, pero el stock sigue en 2.
5. Registre una salida de 1 unidad asociada al paciente: el stock queda en 1 y el detalle aparece en el historial/comprobante. Intente descargar 2 unidades; debe rechazarse sin crear salida ni cambiar el stock.
6. Revise el historial clínico y use la vista de impresión. Compruebe que Administrador no ve ni puede abrir `action=inventario` y que Enfermería sí puede usar todas sus secciones.
