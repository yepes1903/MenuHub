# Instrucciones para Implementar Stock en Productos

## ✅ Cambios Realizados

Se ha implementado completamente la funcionalidad de gestión de stock en el sistema de productos. Los cambios incluyen:

### 1. **Base de Datos**
- ✅ Ya existe la migración `2025-01-27-000003_AddStockToProductos.php` que agrega:
  - `stock` (INT): Cantidad disponible en inventario
  - `stock_minimo` (INT): Stock mínimo para alertas (default: 5)
  - `estado_stock` (ENUM): Estado del stock ('disponible', 'agotado', 'bajo_stock')

### 2. **Modelo (ProductModel.php)**
- ✅ Los campos ya están en `$allowedFields`
- ✅ Ya existen métodos para gestionar stock:
  - `actualizarEstadoStock()`: Actualiza el estado según la cantidad
  - `reducirStock()`: Reduce el stock de un producto
  - `aumentarStock()`: Aumenta el stock de un producto
  - `getProductosStockBajo()`: Obtiene productos con stock bajo
  - `tieneStockSuficiente()`: Verifica disponibilidad

### 3. **Controlador (Admin.php)**
- ✅ Método `agregarProducto()`: Ahora guarda stock, stock_minimo y calcula estado_stock automáticamente
- ✅ Método `editarProducto()`: Ahora actualiza stock, stock_minimo y recalcula estado_stock

### 4. **Vista (Admin/Productos.php)**
- ✅ Formulario de agregar: Campos de "Stock Disponible" y "Stock Mínimo"
- ✅ Formulario de editar: Campos de "Stock Disponible" y "Stock Mínimo"
- ✅ Tabla de productos: Nueva columna "Stock" con indicadores visuales:
  - 🟢 Verde: Stock disponible
  - 🟡 Amarillo: Stock bajo (≤ stock_minimo)
  - 🔴 Rojo: Stock agotado (= 0)
- ✅ JavaScript actualizado para cargar valores de stock al editar

## 🚀 Pasos para Activar

### Paso 1: Ejecutar la Migración
Si aún no has ejecutado la migración, corre este comando en la terminal:

```bash
cd c:\Users\Aprendiz\Desktop\MH\MH\MenuHub\myr
php spark migrate
```

### Paso 2: Verificar la Base de Datos
Verifica que la tabla `productos` tenga las columnas:
- `stock`
- `stock_minimo`
- `estado_stock`

### Paso 3: Actualizar Productos Existentes (Opcional)
Si tienes productos existentes sin valores de stock, puedes ejecutar esta consulta SQL:

```sql
UPDATE productos 
SET stock = 0, 
    stock_minimo = 5, 
    estado_stock = 'agotado' 
WHERE stock IS NULL;
```

O si prefieres darles un stock inicial:

```sql
UPDATE productos 
SET stock = 10, 
    stock_minimo = 5, 
    estado_stock = 'disponible' 
WHERE stock IS NULL;
```

## 📋 Funcionalidades Implementadas

### En el Panel de Administrador:

1. **Agregar Producto**:
   - Campo "Stock Disponible" (obligatorio, mínimo 0)
   - Campo "Stock Mínimo" (obligatorio, mínimo 0, default 5)
   - El sistema calcula automáticamente el `estado_stock`

2. **Editar Producto**:
   - Campos de stock editables
   - Recalcula automáticamente el `estado_stock` al guardar

3. **Visualización en Tabla**:
   - Columna "Stock" con indicadores visuales de color
   - Muestra cantidad disponible y stock mínimo
   - Iconos según el estado (✓, ⚠, ✗)

### Estados de Stock:

- **Disponible** (verde): `stock > stock_minimo`
- **Bajo Stock** (amarillo): `stock ≤ stock_minimo` y `stock > 0`
- **Agotado** (rojo): `stock = 0`

## 🎯 Próximos Pasos Sugeridos

1. **Integrar con el Carrito de Compras**:
   - Verificar stock disponible antes de agregar al carrito
   - Reducir stock al confirmar pedido
   - Mostrar "Agotado" en productos sin stock

2. **Alertas de Stock Bajo**:
   - Notificaciones para administradores cuando un producto tenga stock bajo
   - Dashboard con productos que necesitan reabastecimiento

3. **Historial de Movimientos**:
   - Tabla para registrar entradas y salidas de stock
   - Auditoría de cambios de inventario

## ✨ Ejemplo de Uso

### Agregar un Producto:
1. Ir a Admin → Productos
2. Click en "Añadir producto"
3. Llenar todos los campos incluyendo:
   - Stock Disponible: 50
   - Stock Mínimo: 10
4. Guardar

El sistema automáticamente establecerá `estado_stock = 'disponible'`

### Editar Stock:
1. Click en "Editar" en cualquier producto
2. Modificar "Stock Disponible" (ej: cambiar a 5)
3. Guardar

Si el nuevo stock (5) es ≤ stock_minimo (10), el sistema cambiará automáticamente `estado_stock = 'bajo_stock'`

## 🔧 Archivos Modificados

- ✅ `/myr/app/Views/Admin/Productos.php`
- ✅ `/myr/app/Controllers/Admin.php`
- ✅ `/myr/app/Models/ProductModel.php` (ya tenía los métodos)
- ✅ `/myr/app/Database/Migrations/2025-01-27-000003_AddStockToProductos.php` (ya existía)

---

**Nota**: Todos los cambios están listos y funcionando. Solo necesitas ejecutar la migración si aún no lo has hecho.
