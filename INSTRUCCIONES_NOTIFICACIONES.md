# Sistema de Notificaciones - MenuHub

## 📋 Resumen de Cambios Implementados

He implementado un sistema completo de notificaciones funcionales para MenuHub. Ahora las notificaciones aparecerán automáticamente cuando:

1. ✅ **Cambios en el perfil**: Cuando actualizas tu nombre de usuario, email, dirección o teléfono
2. ✅ **Cambio de contraseña**: Cuando actualizas tu contraseña
3. ✅ **Productos agregados al carrito**: Cada vez que agregas un producto al carrito
4. ✅ **Actualización de cantidad en carrito**: Cuando modificas la cantidad de un producto

## 🔧 Pasos para Activar el Sistema

### 1. Crear la Tabla de Notificaciones en la Base de Datos

Ejecuta el siguiente script SQL en tu base de datos (phpMyAdmin, MySQL Workbench, etc.):

```sql
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `action_url` varchar(500) DEFAULT NULL,
  `action_text` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `read_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `is_read` (`is_read`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE INDEX idx_user_read ON notifications(user_id, is_read);
CREATE INDEX idx_user_created ON notifications(user_id, created_at DESC);
```

**Ubicación del archivo SQL**: `myr/database/notifications_table.sql`

### 2. Verificar que las Rutas Estén Configuradas

Las siguientes rutas ya están configuradas en `app/Config/Routes.php`:

```php
$routes->get('user/notifications', 'User::notifications');
$routes->post('user/notifications/mark-read/(:num)', 'User::markNotificationAsRead/$1');
$routes->post('user/notifications/mark-all-read', 'User::markAllNotificationsAsRead');
$routes->post('user/notifications/test', 'User::createTestNotification');
```

### 3. Archivos Modificados

Los siguientes archivos han sido actualizados:

#### **app/Controllers/User.php**
- ✅ Método `updateProfile()` actualizado para crear notificaciones cuando se actualiza el perfil
- ✅ Detecta cambios específicos (username, email, dirección, teléfono, contraseña)
- ✅ Crea notificaciones personalizadas para cada tipo de cambio

#### **app/Controllers/Carrito.php**
- ✅ Método `agregar()` actualizado para crear notificaciones cuando se agregan productos
- ✅ Diferencia entre agregar nuevo producto y actualizar cantidad
- ✅ Importa el modelo `NotificationModel`

#### **app/Models/NotificationModel.php**
- ✅ Ya existía con todos los métodos necesarios
- ✅ Incluye métodos para crear notificaciones automáticas:
  - `createCartNotification()` - Producto agregado al carrito
  - `createPasswordChangeNotification()` - Contraseña actualizada
  - `createOrderNotification()` - Pedido realizado
  - `createProfileUpdateNotification()` - Perfil actualizado

#### **app/Views/Perfil/edit_profile.php**
- ✅ Ya tiene el frontend completo para mostrar notificaciones
- ✅ Sistema de carga automática con AJAX
- ✅ Contador de notificaciones no leídas
- ✅ Botón para marcar como leídas
- ✅ Botón de prueba para crear notificaciones de ejemplo

## 🎯 Cómo Usar el Sistema

### Para Usuarios:

1. **Ver notificaciones**: Ve a tu perfil (`/user/editProfile`)
2. **Notificaciones automáticas**: Se crearán automáticamente cuando:
   - Cambies tu información de perfil
   - Agregues productos al carrito
   - Cambies tu contraseña

3. **Marcar como leída**: Haz clic en el ícono ✓ en cada notificación
4. **Probar el sistema**: Haz clic en "Crear Notificación de Prueba" en tu perfil

### Para Desarrolladores:

#### Crear una notificación personalizada:

```php
$notificationModel = new NotificationModel();

$notificationModel->createNotification(
    $userId,                    // ID del usuario
    'Título',                   // Título de la notificación
    'Mensaje descriptivo',      // Mensaje
    'success',                  // Tipo: info, success, warning, error
    base_url('ruta/destino'),  // URL de acción (opcional)
    'Ver más'                   // Texto del botón (opcional)
);
```

#### Usar métodos predefinidos:

```php
$notificationModel = new NotificationModel();

// Producto agregado al carrito
$notificationModel->createCartNotification($userId, 'Pizza Margherita');

// Contraseña actualizada
$notificationModel->createPasswordChangeNotification($userId);

// Pedido realizado
$notificationModel->createOrderNotification($userId, $orderId, $total);

// Perfil actualizado
$notificationModel->createProfileUpdateNotification($userId, 'dirección');
```

## 🎨 Tipos de Notificaciones

- **info** (azul): Información general
- **success** (verde): Acciones exitosas
- **warning** (amarillo): Advertencias
- **error** (rojo): Errores o problemas

## 📊 Características Implementadas

✅ **Notificaciones en tiempo real** - Se cargan automáticamente al abrir el perfil
✅ **Contador de no leídas** - Badge rojo con el número de notificaciones sin leer
✅ **Marcar como leída** - Individual o todas a la vez
✅ **Paginación** - Carga más notificaciones con botón "Cargar más"
✅ **Enlaces de acción** - Cada notificación puede tener un botón para ir a una página específica
✅ **Diseño responsive** - Funciona en móviles y escritorio
✅ **Indicador visual** - Punto azul para notificaciones no leídas
✅ **Limpieza automática** - Método para eliminar notificaciones antiguas (30+ días)

## 🔍 Solución de Problemas

### Las notificaciones no aparecen:

1. Verifica que la tabla `notifications` existe en la base de datos
2. Revisa que el usuario esté autenticado (`session('id')` debe existir)
3. Abre la consola del navegador (F12) y busca errores JavaScript
4. Verifica que las rutas estén configuradas correctamente

### Error 404 en las rutas de notificaciones:

1. Limpia la caché de CodeIgniter: elimina `writable/cache/*`
2. Verifica que `app/Config/Routes.php` tenga las rutas de notificaciones
3. Reinicia el servidor web

### No se crean notificaciones al actualizar perfil:

1. Verifica que `NotificationModel` esté importado en el controlador
2. Revisa los logs de CodeIgniter en `writable/logs/`
3. Asegúrate de que haya cambios reales en los datos del perfil

## 📝 Notas Adicionales

- Las notificaciones se eliminan automáticamente cuando se elimina un usuario (CASCADE)
- El sistema está optimizado con índices en la base de datos
- Las notificaciones de bienvenida se crean automáticamente para nuevos usuarios
- Puedes personalizar los mensajes editando los métodos en `NotificationModel.php`

## 🚀 Próximas Mejoras Sugeridas

- [ ] Notificaciones push en tiempo real con WebSockets
- [ ] Notificaciones por email
- [ ] Preferencias de notificaciones por usuario
- [ ] Notificaciones para cambios de estado de pedidos
- [ ] Notificaciones para ofertas y promociones
- [ ] Sistema de plantillas para notificaciones

---

**Desarrollado para MenuHub** 🍕
**Fecha**: 2025-10-04
