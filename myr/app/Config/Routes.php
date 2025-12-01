<?php
// Rutas para el administrador

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Ruta principal
$routes->get('/', 'Home::index');

$routes->get('/resenas', 'Resenas::index');

// Rutas para el usuario
$routes->get('/registro', 'User::registro');
$routes->post('/registroGuardar', 'User::registroGuardar');
$routes->get('/registroTienda', 'User::registroTienda');
$routes->post('/registroTiendaGuardar', 'User::registroTiendaGuardar');
$routes->get('/tienda/pendiente', 'User::tiendaPendiente');
$routes->get('/login', 'User::login');
$routes->post('/loginValidar', 'User::loginValidar');
$routes->get('/logout', 'User::logout');
$routes->get('admin/microstats', 'Admin::microstats');
// Rutas para autenticación con Google
$routes->post('/google-auth', 'User::googleAuth');
// Flujo OAuth con access_token (para botón personalizado)
$routes->post('/google-auth-oauth', 'User::googleAuthOAuth');

// Rutas para recuperación de contraseña
$routes->post('/request-password-reset', 'User::requestPasswordReset');
$routes->get('/reset-password', 'User::resetPassword');
$routes->post('/process-password-reset', 'User::processPasswordReset');
$routes->get('/profile/edit', 'User::editProfile');
$routes->post('user/updateProfile', 'User::updateProfile');
$routes->get('user/editProfile', 'User::editProfile');

// Rutas para el administrador
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('/', 'Admin::dashboard');
    $routes->post('actualizar_user', 'Admin::actualizar_user');
    $routes->post('eliminarUsuario/(:num)', 'Admin::eliminarUsuario/$1');
    $routes->post('cambiarRol/(:num)', 'Admin::cambiarRol/$1');
    $routes->post('crearUsuario', 'Admin::crearUsuario');
    $routes->get('usuarios', 'Admin::index');
    $routes->get('productos', 'Admin::productos');
    $routes->get('resenas', 'Admin::resenas');
    $routes->post('resenas/eliminar/(:num)', 'Admin::eliminarResena/$1');
    $routes->post('resenas/actualizar/(:num)', 'Admin::actualizarResena/$1');
    $routes->get('pedidos', 'Admin::pedidos');
    $routes->get('verPedido/(:num)', 'Admin::verPedido/$1');
    $routes->post('actualizarEstadoPedido/(:num)', 'Admin::actualizarEstadoPedido/$1');
    $routes->post('eliminarPedido/(:num)', 'Admin::eliminarPedido/$1');
    
    // Rutas para gestión de tiendas
    $routes->get('tiendas', 'TiendaController::index');
    $routes->get('tiendas/ver/(:num)', 'TiendaController::ver/$1');
    $routes->get('tiendas/editar/(:num)', 'TiendaController::editar/$1');
    $routes->post('tiendas/actualizar/(:num)', 'TiendaController::actualizar/$1');
    $routes->post('tiendas/aprobar/(:num)', 'TiendaController::aprobar/$1');
    $routes->post('tiendas/rechazar/(:num)', 'TiendaController::rechazar/$1');
    $routes->post('tiendas/suspender/(:num)', 'TiendaController::suspender/$1');
    $routes->post('tiendas/eliminar/(:num)', 'TiendaController::eliminar/$1');
});

$routes->get('/profile', 'User::profile');
$routes->get('/user/profile', 'User::profile');
$routes->get('/user/orders', 'User::orders');

// Rutas para tiendas
$routes->group('tienda', ['filter' => 'auth:tienda'], function($routes) {
    $routes->get('dashboard', 'TiendaController::dashboard');
    $routes->get('perfil', 'TiendaController::perfil');
    $routes->post('actualizar-perfil', 'TiendaController::actualizarPerfil');
    
    // Gestión de productos de tienda
    $routes->get('productos', 'TiendaController::productos');
    $routes->post('crear-producto', 'TiendaController::crearProducto');
    $routes->post('editar-producto/(:num)', 'TiendaController::editarProducto/$1');
    $routes->post('eliminar-producto/(:num)', 'TiendaController::eliminarProducto/$1');
    
    // Gestión de pedidos de tienda
    $routes->get('pedidos', 'TiendaController::pedidos');
    $routes->get('pedido/(:num)', 'TiendaController::verPedido/$1'); // AJAX
    $routes->get('ver-pedido/(:num)', 'TiendaController::verPedidoCompleto/$1'); // Vista completa
    $routes->post('pedido/estado/(:num)', 'TiendaController::cambiarEstadoPedido/$1');
    
    // Estadísticas detalladas (API)
    $routes->get('estadisticas-detalladas', 'TiendaController::estadisticasDetalladas');
});

// Rutas públicas para tiendas
$routes->get('tiendas/buscar', 'TiendaController::buscar');
$routes->get('tiendas/categoria/(:any)', 'TiendaController::porCategoria/$1');

$routes->get('productos', 'Productos::index');
$routes->post('productos/agregar', 'Admin::agregarProducto');
$routes->post('productos/eliminar/(:num)', 'Admin::eliminarProducto/$1');
$routes->post('productos/editar/(:num)', 'Admin::editarProducto/$1');

$routes->group('carrito', function($routes) {
    $routes->get('/', 'Carrito::index');
    $routes->post('agregar', 'Carrito::agregar');
    $routes->post('actualizar', 'Carrito::actualizar');
    $routes->post('eliminar', 'Carrito::eliminar');
    $routes->post('vaciar', 'Carrito::vaciar');
    $routes->get('count', 'Carrito::contarItems');
    $routes->post('metodo-entrega', 'Carrito::actualizarMetodoEntrega');
});

// Pagos simulados
$routes->post('payments/checkout', 'Payments::checkout');
$routes->get('payments', 'Payments::page');
$routes->get('payments/summary', 'Payments::summary');
$routes->get('payments/invoice/(:num)', 'Payments::invoice/$1');
$routes->get('payments/invoice/(:num)/pdf', 'Payments::invoicePdf/$1');

// Rutas para favoritos
$routes->group('favorites', function($routes) {
    $routes->get('/', 'Favorites::index');
    $routes->get('count', 'Favorites::count');
    $routes->post('add', 'Favorites::add');
    $routes->post('remove', 'Favorites::remove');
    $routes->post('toggle', 'Favorites::toggle');
    $routes->post('check', 'Favorites::check');
});

// Ruta de prueba para favoritos
$routes->get('test-favorites', 'Favorites::test');

$routes->get('/quemas', 'Quemas::index');
$routes->get('/juego-volver', 'Quemas::index');

// Otras rutas públicas
$routes->get('/instructivo', 'Home::instructivo');
$routes->get('/player', 'Home::player');
$routes->get('/locales', 'Home::locales');
$routes->get('/api/locales', 'Home::localesData');
$routes->get('/api/test-coordenadas', 'Home::testCoordenadas');

// Sistema de Reseñas
$routes->get('resenas', 'Resenas::index');
$routes->get('resenas/crear', 'Resenas::create');
$routes->post('resenas/guardar', 'Resenas::store');
$routes->get('resenas/crear-producto', 'Resenas::crearProducto');
$routes->get('resenas/crear-local', 'Resenas::crearLocal');
$routes->post('resenas/guardar-producto', 'Resenas::guardarProducto');
$routes->post('resenas/guardar-local', 'Resenas::guardarLocal');
$routes->get('resenas/editar/(:num)', 'Resenas::edit/$1');
$routes->post('resenas/actualizar/(:num)', 'Resenas::update/$1');
$routes->get('resenas/confirmar-eliminar/(:num)', 'Resenas::confirmDelete/$1');
$routes->post('resenas/eliminar/(:num)', 'Resenas::delete/$1');
$routes->get('resenas/producto/(:num)', 'Resenas::product/$1');
$routes->get('resenas/mis-resenas', 'Resenas::myReviews');

// Rutas para reseñas de tiendas
$routes->get('resenas/tienda/(:num)', 'Resenas::tienda/$1');
$routes->get('resenas/tienda/(:num)/crear', 'Resenas::createTiendaReview/$1');
$routes->post('resenas/tienda/(:num)/guardar', 'Resenas::storeTiendaReview/$1');

// Rutas recuperar contraseña
$routes->get('user/forgotPassword', 'User::forgotPassword');
$routes->post('user/processForgotPassword', 'User::processForgotPassword');
$routes->get('user/resetPassword/(:any)', 'User::resetPassword/$1');
$routes->post('user/processResetPassword', 'User::processResetPassword');

// Rutas de notificaciones
$routes->get('user/notifications', 'User::notifications');
$routes->post('user/notifications/mark-read/(:num)', 'User::markNotificationAsRead/$1');
$routes->post('user/notifications/mark-all-read', 'User::markAllNotificationsAsRead');
$routes->post('user/notifications/test', 'User::createTestNotification');

// Sistema de notificaciones
$routes->get('notifications', 'Notifications::index');
$routes->get('notifications/unread', 'Notifications::getUnread');
$routes->post('notifications/mark-as-read/(:num)', 'Notifications::markAsRead/$1');
$routes->post('notifications/mark-all-read', 'Notifications::markAllAsRead');
$routes->post('notifications/test', 'Notifications::createTest');
$routes->get('notifications/stats', 'Notifications::getStats');

// Sistema de notificaciones de admin
$routes->get('admin-notifications', 'AdminNotifications::index');
$routes->get('admin-notifications/unread', 'AdminNotifications::getUnread');
$routes->post('admin-notifications/mark-as-read/(:num)', 'AdminNotifications::markAsRead/$1');
$routes->post('admin-notifications/mark-all-read', 'AdminNotifications::markAllAsRead');
$routes->post('admin-notifications/create-test', 'AdminNotifications::createTest');
$routes->get('admin-notifications/stats', 'AdminNotifications::getStats');

// Rutas del reproductor de música
$routes->get('musica', 'Musica::index');
$routes->get('musica/buscar', 'Musica::buscar');
$routes->get('musica/populares', 'Musica::populares');
$routes->get('musica/cancion/(:any)', 'Musica::obtenerCancion/$1');
$routes->get('musica/genero/(:any)', 'Musica::porGenero/$1');
$routes->get('musica/test', 'Musica::test');

// Rutas para juegos
$routes->get('juegos/1', 'Juegos::juego1');

// Microservicio de Estadísticas
$routes->group('api/stats', function($routes) {
    $routes->get('/', 'Api\Stats::index');
    $routes->get('health', 'Api\Stats::health');
    $routes->get('users', 'Api\Stats::users');
    $routes->get('stores', 'Api\Stats::stores');
});