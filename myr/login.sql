-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 25-11-2025 a las 16:20:14
-- Versión del servidor: 8.4.3
-- Versión de PHP: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `login`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` int UNSIGNED NOT NULL,
  `type` enum('store_validation','store_approved','store_rejected') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'store_validation',
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `tienda_id` int UNSIGNED DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `admin_notifications`
--

INSERT INTO `admin_notifications` (`id`, `type`, `title`, `message`, `tienda_id`, `is_read`, `created_at`) VALUES
(1, 'store_validation', 'Nueva Solicitud de Tienda', 'La tienda \"Restaurante El Buen Sabor\" está en etapa de validación y requiere aprobación.', 1, 0, '2025-10-22 14:05:47'),
(2, 'store_validation', 'Nueva Solicitud de Tienda', 'La tienda \"Pizzería Italiana\" está en etapa de validación y requiere aprobación.', 2, 0, '2025-10-22 14:05:47'),
(3, 'store_approved', 'Tienda Aprobada', 'La tienda \"Café Central\" ha sido aprobada y está activa.', 3, 0, '2025-10-22 14:05:47'),
(4, 'store_rejected', 'Tienda Rechazada', 'La tienda \"Restaurante XYZ\" ha sido rechazada por documentación incompleta.', 4, 0, '2025-10-22 14:05:47'),
(5, 'store_validation', 'Nueva Solicitud de Tienda', 'Se ha recibido una nueva solicitud de tienda \"Restaurante El Buen Sabor\" que requiere revisión y aprobación.', 1, 1, '2025-10-22 15:20:43'),
(6, 'store_validation', 'Tienda en Revisión', 'La tienda \"Cafetería Central\" ha sido enviada para validación.', 2, 0, '2025-10-22 14:20:43'),
(7, 'store_approved', 'Tienda Aprobada', 'La tienda \"Pizzería La Delicia\" ha sido aprobada y está activa.', 3, 1, '2025-10-22 13:20:43'),
(8, 'store_rejected', 'Tienda Rechazada', 'La tienda \"Panadería Artesanal\" ha sido rechazada debido a información incompleta.', 4, 0, '2025-10-22 12:20:43'),
(9, 'store_validation', 'Nueva Solicitud de Tienda', 'Se ha recibido una nueva solicitud de tienda \"Sushi Bar Tokyo\" que requiere revisión y aprobación.', 5, 0, '2025-10-22 14:50:43'),
(10, 'store_validation', 'Nueva Solicitud de Tienda', 'Se ha recibido una nueva solicitud de tienda \"Restaurante El Buen Sabor\" que requiere revisión y aprobación.', 1, 1, '2025-10-22 15:28:43'),
(11, 'store_validation', 'Tienda en Revisión', 'La tienda \"Cafetería Central\" ha sido enviada para validación.', 2, 0, '2025-10-22 14:28:43'),
(12, 'store_approved', 'Tienda Aprobada', 'La tienda \"Pizzería La Delicia\" ha sido aprobada y está activa.', 3, 1, '2025-10-22 13:28:43'),
(13, 'store_rejected', 'Tienda Rechazada', 'La tienda \"Panadería Artesanal\" ha sido rechazada debido a información incompleta.', 4, 0, '2025-10-22 12:28:43'),
(14, 'store_validation', 'Nueva Solicitud de Tienda', 'Se ha recibido una nueva solicitud de tienda \"Sushi Bar Tokyo\" que requiere revisión y aprobación.', 5, 0, '2025-10-22 14:58:43'),
(15, 'store_validation', 'Nueva Solicitud de Tienda', 'La tienda \'Los Pollo Hermanos\' está en etapa de validación y requiere aprobación.', 6, 1, '2025-10-22 15:32:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `producto_id` int UNSIGNED NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `fecha_agregado` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `carrito`
--

INSERT INTO `carrito` (`id`, `usuario_id`, `producto_id`, `cantidad`, `fecha_agregado`) VALUES
(39, 34, 4, 6, '2025-09-29 13:19:54'),
(40, 34, 5, 1, '2025-09-29 13:29:10'),
(60, 43, 8, 2, '2025-11-25 11:55:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favorites`
--

CREATE TABLE `favorites` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(2, 39, 4, '2025-10-20 16:13:53', '2025-10-20 16:13:53'),
(3, 39, 5, '2025-10-20 16:16:31', '2025-10-20 16:16:31'),
(4, 39, 6, '2025-10-20 16:18:31', '2025-10-20 16:18:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2025-10-02-212212', 'App\\Database\\Migrations\\CreateTiendasTable', 'default', 'App', 1759440225, 1),
(2, '2025-10-02-222908', 'App\\Database\\Migrations\\AddTiendaIdToProducts', 'default', 'App', 1759444591, 2),
(3, '2025-01-27-000000', 'App\\Database\\Migrations\\CreateNotificationsTable', 'default', 'App', 1759451788, 3),
(4, '2025-01-27-000000', 'App\\Database\\Migrations\\AddTiendaIdToReviews', 'default', 'App', 1760543111, 4),
(5, '2025-01-27-000001', 'App\\Database\\Migrations\\AddEvaluationFieldsToReviews', 'default', 'App', 1760545371, 5),
(6, '2025-01-27-000002', 'App\\Database\\Migrations\\MakeProductIdNullable', 'default', 'App', 1760545900, 6),
(7, '2025-01-27-000003', 'App\\Database\\Migrations\\AddStockToProductos', 'default', 'App', 1760617504, 7),
(8, '2025-01-27-000004', 'App\\Database\\Migrations\\AddGoogleAuthFields', 'default', 'App', 1760626122, 8),
(9, '2025-01-27-000005', 'App\\Database\\Migrations\\CreatePasswordResetTokens', 'default', 'App', 1760626122, 8),
(10, '2025-01-27-000006', 'App\\Database\\Migrations\\CreateFavoritesTable', 'default', 'App', 1760975064, 9),
(11, '2025-01-27-000001', 'App\\Database\\Migrations\\CreateNotificationsTable', 'default', 'App', 1764080204, 10),
(12, '2025-01-27-000002', 'App\\Database\\Migrations\\CreateAdminNotificationsTable', 'default', 'App', 1764080254, 11),
(13, '2025-11-06-000001', 'App\\Database\\Migrations\\CreatePayments', 'default', 'App', 1764080280, 12),
(14, '2025-11-20-000002', 'App\\Database\\Migrations\\AddDeliveryMethodToOrders', 'default', 'App', 1764080280, 12),
(15, '2025-11-21-000003', 'App\\Database\\Migrations\\EnsureOrderDeliveryFields', 'default', 'App', 1764080280, 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notifications`
--

CREATE TABLE `notifications` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('info','success','warning','error') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `action_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `action_text` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `action_url`, `action_text`, `created_at`, `read_at`) VALUES
(6, 24, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:21:32', NULL),
(7, 24, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:21:32', NULL),
(8, 24, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:21:32', NULL),
(9, 24, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:21:32', NULL),
(10, 24, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:21:32', NULL),
(11, 22, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(12, 22, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(13, 22, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(14, 22, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(15, 22, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(16, 23, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(17, 23, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(18, 23, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(19, 23, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(20, 23, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(21, 25, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(22, 25, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(23, 25, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(24, 25, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(25, 25, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(26, 26, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(27, 26, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(28, 26, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(29, 26, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(30, 26, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(31, 27, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(32, 27, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(33, 27, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(34, 27, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(35, 27, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(36, 28, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(37, 28, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(38, 28, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(39, 28, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(40, 28, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(41, 29, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(42, 29, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(43, 29, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(44, 29, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(45, 29, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(46, 30, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(47, 30, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(48, 30, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(49, 30, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(50, 30, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(51, 31, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(52, 31, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(53, 31, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(54, 31, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(55, 31, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(56, 32, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(57, 32, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(58, 32, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(59, 32, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(60, 32, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(61, 33, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(62, 33, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(63, 33, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(64, 33, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(65, 33, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(66, 34, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(67, 34, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(68, 34, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(69, 34, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(70, 34, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(71, 35, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(72, 35, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(73, 35, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(74, 35, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(75, 35, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(76, 36, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(77, 36, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(78, 36, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(79, 36, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(80, 36, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(81, 37, '¡Bienvenido a MenuHub!', 'Has iniciado sesión exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:23:55', NULL),
(82, 37, 'Producto agregado al carrito', 'Has agregado \"Pizza Margherita\" a tu carrito de compras.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-03 01:23:55', NULL),
(83, 37, 'Pedido realizado', 'Tu pedido #12345 ha sido realizado exitosamente por un total de $25.99', 'success', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(84, 37, 'Perfil actualizado', 'Has actualizado tu información de perfil correctamente.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(85, 37, 'Contraseña cambiada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte inmediatamente.', 'warning', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-03 01:23:55', NULL),
(86, 38, '¡Bienvenido a MenuHub!', 'Has creado tu cuenta exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-03 01:24:44', NULL),
(87, 38, 'Completa tu perfil', 'Asegúrate de completar toda la información de tu perfil para una mejor experiencia.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Completar perfil', '2025-10-03 01:24:44', NULL),
(88, 38, 'Descubre nuestras tiendas', 'Explora las diferentes tiendas disponibles y encuentra la comida que más te guste.', 'info', 0, 'http://localhost:8080/productos', 'Explorar tiendas', '2025-10-03 01:24:44', NULL),
(89, 39, '¡Bienvenido a MenuHub!', 'Has creado tu cuenta exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 1, 'http://localhost:8080/productos', 'Ver productos', '2025-10-04 17:41:34', '2025-10-06 02:49:46'),
(90, 39, 'Completa tu perfil', 'Asegúrate de completar toda la información de tu perfil para una mejor experiencia.', 'info', 1, 'http://localhost:8080/user/editProfile', 'Completar perfil', '2025-10-04 17:41:34', '2025-10-06 02:49:46'),
(91, 39, 'Descubre nuestras tiendas', 'Explora las diferentes tiendas disponibles y encuentra la comida que más te guste.', 'info', 1, 'http://localhost:8080/productos', 'Explorar tiendas', '2025-10-04 17:41:34', '2025-10-06 02:49:46'),
(92, 39, 'Producto agregado al carrito', 'Has agregado \'Bebida Gaseosa\' a tu carrito de compras.', 'success', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-04 18:06:47', '2025-10-06 02:49:46'),
(93, 39, 'Dirección actualizada', 'Has actualizado tu dirección de entrega.', 'info', 1, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-04 18:07:10', '2025-10-06 02:49:24'),
(94, 39, 'Dirección actualizada', 'Has actualizado tu dirección de entrega.', 'info', 1, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-06 02:55:15', '2025-10-06 02:55:17'),
(95, 39, 'Contraseña actualizada', 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte.', 'warning', 1, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-10-06 02:58:12', '2025-10-06 02:58:15'),
(96, 39, 'Producto agregado al carrito', 'Has agregado \'Arroz\' a tu carrito de compras.', 'success', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-06 17:56:06', '2025-10-22 12:30:58'),
(97, 39, 'Producto agregado al carrito', 'Has agregado \'Leche Deslactosada\' a tu carrito de compras.', 'success', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-15 14:36:37', '2025-10-22 12:30:58'),
(98, 39, 'Producto agregado al carrito', 'Has agregado \'Leche Condensada\' a tu carrito de compras.', 'success', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-15 14:37:55', '2025-10-22 12:30:58'),
(99, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Leche Condensada\' en tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-15 14:37:58', '2025-10-15 14:57:42'),
(100, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Bebida Gaseosa\' en tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 11:39:41', '2025-10-22 12:30:58'),
(101, 39, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra ques\' a tu carrito de compras.', 'success', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 11:40:06', '2025-10-22 12:30:58'),
(102, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Leche Condensada\' en tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 11:44:24', '2025-10-22 12:30:58'),
(103, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Leche Deslactosada\' en tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 11:48:29', '2025-10-22 12:30:58'),
(104, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Leche Deslactosada\' en tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 11:48:29', '2025-10-22 12:30:58'),
(105, 39, 'Producto eliminado del carrito', 'Has eliminado \'Bebida Gaseosa\' de tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:07:57', '2025-10-22 12:30:58'),
(106, 39, 'Producto eliminado del carrito', 'Has eliminado \'Leche Deslactosada\' de tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:08:02', '2025-10-22 12:30:58'),
(107, 39, 'Producto eliminado del carrito', 'Has eliminado \'Leche Condensada\' de tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:13:35', '2025-10-22 12:30:58'),
(108, 39, 'Producto eliminado del carrito', 'Has eliminado \'Arroz\' de tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:13:41', '2025-10-22 12:30:58'),
(109, 39, 'Producto eliminado del carrito', 'Has eliminado \'Hamburguesa Ultra ques\' de tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:13:52', '2025-10-22 12:30:58'),
(110, 39, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra\' a tu carrito de compras.', 'success', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:15:51', '2025-10-22 12:30:58'),
(111, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra\' en tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:15:52', '2025-10-22 12:30:58'),
(112, 39, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra ques\' a tu carrito de compras.', 'success', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:33:20', '2025-10-22 12:30:58'),
(113, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 1, 'http://localhost:8080/carrito', 'Ver carrito', '2025-10-16 12:33:21', '2025-10-22 12:30:58'),
(114, 41, '¡Bienvenido a MenuHub!', 'Has creado tu cuenta exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-10-17 11:56:52', NULL),
(115, 41, 'Completa tu perfil', 'Asegúrate de completar toda la información de tu perfil para una mejor experiencia.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Completar perfil', '2025-10-17 11:56:52', NULL),
(116, 41, 'Descubre nuestras tiendas', 'Explora las diferentes tiendas disponibles y encuentra la comida que más te guste.', 'info', 0, 'http://localhost:8080/productos', 'Explorar tiendas', '2025-10-17 11:56:52', NULL),
(117, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-04 16:19:43', NULL),
(118, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-04 16:19:43', NULL),
(119, 39, 'Teléfono actualizado', 'Has actualizado tu número de teléfono.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-11-04 16:22:53', NULL),
(120, 42, '¡Bienvenido a MenuHub!', 'Has creado tu cuenta exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-11-14 12:00:43', NULL),
(121, 42, 'Completa tu perfil', 'Asegúrate de completar toda la información de tu perfil para una mejor experiencia.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Completar perfil', '2025-11-14 12:00:43', NULL),
(122, 42, 'Descubre nuestras tiendas', 'Explora las diferentes tiendas disponibles y encuentra la comida que más te guste.', 'info', 0, 'http://localhost:8080/productos', 'Explorar tiendas', '2025-11-14 12:00:43', NULL),
(123, 42, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra ques\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-14 12:01:36', NULL),
(124, 42, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra ques\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-14 13:50:51', NULL),
(125, 42, 'Producto agregado al carrito', 'Has agregado \'Bandera de mierda\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-20 12:43:47', NULL),
(126, 42, 'Compra completada', 'Tu pedido #7 ha sido confirmado por $120,000.00', 'success', 0, 'http://localhost:8080/payments/invoice/7', 'Ver factura', '2025-11-20 12:44:40', NULL),
(127, 39, 'Compra completada', 'Tu pedido #4 ha sido confirmado por $400,000.00', 'success', 0, 'http://localhost:8080/payments/invoice/4', 'Ver factura', '2025-11-20 15:14:41', NULL),
(128, 39, 'Producto agregado al carrito', 'Has agregado \'Bandera de mierda\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-20 15:41:50', NULL),
(129, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Bandera de mierda\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-20 15:42:18', NULL),
(130, 39, 'Producto eliminado del carrito', 'Has eliminado \'Bandera de mierda\' de tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-20 16:22:54', NULL),
(131, 39, 'Producto agregado al carrito', 'Has agregado \'Bandera de mierda\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-20 16:23:04', NULL),
(132, 39, 'Producto eliminado del carrito', 'Has eliminado \'Bandera de mierda\' de tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-20 16:26:00', NULL),
(133, 39, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra ques\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-20 16:26:06', NULL),
(134, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-21 12:18:59', NULL),
(135, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-21 12:43:26', NULL),
(136, 43, '¡Bienvenido a MenuHub!', 'Has creado tu cuenta exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!', 'success', 0, 'http://localhost:8080/productos', 'Ver productos', '2025-11-25 11:52:03', NULL),
(137, 43, 'Completa tu perfil', 'Asegúrate de completar toda la información de tu perfil para una mejor experiencia.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Completar perfil', '2025-11-25 11:52:03', NULL),
(138, 43, 'Descubre nuestras tiendas', 'Explora las diferentes tiendas disponibles y encuentra la comida que más te guste.', 'info', 0, 'http://localhost:8080/productos', 'Explorar tiendas', '2025-11-25 11:52:03', NULL),
(139, 43, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra ques\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-25 11:53:45', NULL),
(140, 43, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-25 11:54:28', NULL),
(141, 43, 'Producto eliminado del carrito', 'Has eliminado \'Hamburguesa Ultra ques\' de tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-25 11:55:07', NULL),
(142, 43, 'Producto agregado al carrito', 'Has agregado \'Hamburguesa Ultra ques\' a tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-25 11:55:20', NULL),
(143, 43, 'Teléfono actualizado', 'Has actualizado tu número de teléfono.', 'info', 0, 'http://localhost:8080/user/editProfile', 'Ver perfil', '2025-11-25 11:55:47', NULL),
(144, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-25 14:07:02', NULL),
(145, 39, 'Carrito actualizado', 'Has actualizado la cantidad de \'Hamburguesa Ultra ques\' en tu carrito.', 'info', 0, 'http://localhost:8080/carrito', 'Ver carrito', '2025-11-25 14:21:40', NULL),
(146, 39, 'Compra completada', 'Tu pedido #8 ha sido confirmado por $400,000.00', 'success', 0, 'http://localhost:8080/payments/invoice/8', 'Ver factura', '2025-11-25 15:03:40', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `delivery_method` varchar(20) DEFAULT 'delivery',
  `delivery_address` text NOT NULL,
  `delivery_note` text,
  `phone` varchar(20) NOT NULL,
  `notes` text,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `delivery_method`, `delivery_address`, `delivery_note`, `phone`, `notes`, `created_at`, `updated_at`) VALUES
(1, 34, 28000.00, 'processing', 'delivery', 'Dirección pendiente', NULL, '3006518829', 'Pedido creado automáticamente desde el carrito', '2025-10-01 02:40:40', '2025-10-01 02:40:40'),
(2, 37, 4000.00, 'completed', 'delivery', 'Dirección pendiente', NULL, '3006518829', 'Pedido creado automáticamente desde el carrito', '2025-10-03 00:38:38', '2025-10-06 04:26:58'),
(3, 39, 12341421.00, 'completed', 'delivery', 'Dirección pendiente', NULL, '3006518891', 'Pedido creado automáticamente desde el carrito', '2025-10-04 18:06:47', '2025-10-06 04:11:08'),
(4, 39, 400000.00, 'completed', 'delivery', 'Dirección pendiente', NULL, '3006518891', 'Pedido creado automáticamente desde el carrito', '2025-10-06 17:56:06', '2025-11-20 15:14:39'),
(5, 42, 100000.00, 'completed', 'delivery', 'Dirección pendiente', NULL, '3226348881', 'Pedido creado automáticamente desde el carrito', '2025-11-14 12:01:36', '2025-11-14 12:13:56'),
(6, 42, 100000.00, 'completed', 'delivery', 'Dirección pendiente', NULL, '3226348881', 'Pedido creado automáticamente desde el carrito', '2025-11-14 13:50:51', '2025-11-14 14:24:14'),
(7, 42, 120000.00, 'completed', 'delivery', 'Dirección pendiente', NULL, '3226348881', 'Pedido creado automáticamente desde el carrito', '2025-11-20 12:43:48', '2025-11-20 12:44:34'),
(8, 39, 400000.00, 'completed', 'pickup', 'Recoger en tienda', 'ire vestido de negro', '3006518890', 'Pedido creado automáticamente desde el carrito', '2025-11-25 14:21:32', '2025-11-25 15:03:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 4, 6, 4000.00, 24000.00),
(2, 1, 5, 1, 4000.00, 4000.00),
(4, 3, 3, 1, 12341421.00, 12341421.00),
(63, 4, 8, 4, 100000.00, 400000.00),
(64, 5, 8, 1, 100000.00, 100000.00),
(65, 6, 8, 1, 100000.00, 100000.00),
(66, 7, 9, 1, 120000.00, 120000.00),
(68, 8, 8, 4, 100000.00, 400000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` int UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_type` enum('user','tienda') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`id`, `email`, `token`, `user_type`, `expires_at`, `used`, `created_at`) VALUES
(1, 'mateoyepesrojas@gmail.com', '125bacd2909c8c7547502426792b1c83333295490faa3fa7eb933e4a5208f1fb', 'user', '2025-10-16 17:01:03', 0, '2025-10-16 16:01:03'),
(2, 'brandonadri03@gmail.com', 'ad5424402f10f44d553852c96ca800643abc1d06b36a90c2ea46f84cbdb0b1c0', 'user', '2025-11-25 13:43:50', 0, '2025-11-25 12:43:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payments`
--

CREATE TABLE `payments` (
  `id` int UNSIGNED NOT NULL,
  `order_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('approved','declined','pending') NOT NULL DEFAULT 'approved',
  `card_brand` varchar(32) DEFAULT NULL,
  `card_last4` varchar(4) DEFAULT NULL,
  `authorization_code` varchar(32) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `user_id`, `amount`, `status`, `card_brand`, `card_last4`, `authorization_code`, `created_at`, `updated_at`) VALUES
(1, 5, 42, 100000.00, 'approved', 'Visa', '7943', 'F541617A', '2025-11-14 12:13:56', '2025-11-14 12:13:56'),
(2, 6, 42, 100000.00, 'approved', 'Amex', '9336', 'DB9014A7', '2025-11-14 14:24:14', '2025-11-14 14:24:14'),
(3, 7, 42, 120000.00, 'approved', 'Visa', '1614', 'AB019B40', '2025-11-20 12:44:34', '2025-11-20 12:44:34'),
(4, 4, 39, 400000.00, 'approved', 'Visa', '9861', '5009A465', '2025-11-20 15:14:39', '2025-11-20 15:14:39'),
(5, 8, 39, 400000.00, 'approved', 'Mastercard', '2179', '6ECE8A62', '2025-11-25 15:03:38', '2025-11-25 15:03:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int UNSIGNED NOT NULL,
  `tienda_id` int UNSIGNED DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `categoria` varchar(50) NOT NULL,
  `proveedor` varchar(100) NOT NULL,
  `average_rating` decimal(3,2) DEFAULT '0.00',
  `stock` int UNSIGNED DEFAULT '0' COMMENT 'Cantidad disponible en stock',
  `stock_minimo` int UNSIGNED DEFAULT '5' COMMENT 'Stock mínimo para alertas',
  `estado_stock` enum('disponible','agotado','bajo_stock') DEFAULT 'disponible' COMMENT 'Estado del stock del producto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `tienda_id`, `nombre`, `descripcion`, `precio`, `imagen`, `categoria`, `proveedor`, `average_rating`, `stock`, `stock_minimo`, `estado_stock`) VALUES
(3, NULL, 'Bebida Gaseosa', 'peroq eue esta pasando', 12341421.00, '1761048670_68facc1afd7ffe5dcc24.png', 'Bebidas', 'Leona', 0.00, 15, 5, 'disponible'),
(4, NULL, 'Leche Deslactosada', 'Leche deliciosa con poderes', 4000.00, '1751918873_35825ae0b206dabbb764.png', 'Bebidas', 'Proveedor 2', 0.00, 3, 5, 'bajo_stock'),
(5, NULL, 'Leche Condensada', 'Deliciosa mezcla de sabores', 4000.00, '1751919065_b6dd847c1e7ba04eeea2.png', 'Snacks', 'Proveedor 3', 0.00, 0, 5, 'agotado'),
(6, NULL, 'Arroz', 'Mezcla de trigo', 2000.00, '1751919205_1152f45b7b31d2c5e1a8.jpg', 'Postres', 'Proveedor 2', 0.00, 25, 10, 'disponible'),
(8, 1, 'Hamburguesa Ultra ques', 'quesudaadsa', 100000.00, '1759792229_52b752adc0e1c23d9d4d.png', 'Salud y Bienestar', 'Alquería', 0.00, 7, 50, 'bajo_stock'),
(9, 2, 'Bandera de mierda', 'shityassflag', 120000.00, '1760616427_fbdeebd68b80fb042f1b.jpg', 'Productos de Aseo', 'Alpina', 0.00, 11, 8, 'disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `product_id` int UNSIGNED DEFAULT NULL COMMENT 'ID del producto (nullable para reseñas de tiendas)',
  `tienda_id` int UNSIGNED DEFAULT NULL COMMENT 'ID de la tienda para reseñas de locales',
  `review_type` enum('product','tienda') DEFAULT 'product' COMMENT 'Tipo de reseña: producto o tienda',
  `user_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `rating` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `aspectos_evaluacion` text COMMENT 'JSON con evaluación detallada de aspectos del local',
  `destacados` text COMMENT 'JSON con aspectos destacados del local'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `tienda_id`, `review_type`, `user_id`, `order_id`, `rating`, `title`, `comment`, `image`, `created_at`, `updated_at`, `status`, `aspectos_evaluacion`, `destacados`) VALUES
(4, 4, NULL, 'product', 31, NULL, 1, 'FEISIMO', 'Me parece una completa vergüenza que al llegar a mi hogar y abrir la leche, haya un bicho muerto dentro del envase. Para acabar de ajustar la fecha de caducidad de esta ya habia pasado hace 1 mes, como es posible que vendan productos caducados. Definitivamente que MENOSPRECIO.', '1757698244_bc136330718dd34eea73.jpg', '2025-09-12 17:30:44', '2025-09-12 18:57:09', 'approved', NULL, NULL),
(7, 6, NULL, 'product', 31, NULL, 1, 'GAS', 'el peor arroz que he probado en mi vida, en mal estado, caducado y con gusanos incluidos. UNA VERGÜENZA', '1758639951_f2a58cc4398bc7ecd31d.jpeg', '2025-09-23 15:05:51', '2025-09-23 15:05:51', 'approved', NULL, NULL),
(9, NULL, 1, 'tienda', 31, NULL, 5, 'Excelente restaurante', 'La comida está deliciosa, el servicio es muy bueno y el ambiente es agradable. Definitivamente volveré.', NULL, '2025-10-15 16:31:52', '2025-10-15 16:31:52', 'approved', '{\"sabor\":5,\"presentacion\":4,\"temperatura\":5,\"atencion\":5,\"velocidad\":4,\"amabilidad\":5,\"limpieza\":5,\"decoracion\":4,\"comodidad\":5,\"precios\":4,\"cantidad\":5,\"valor\":5}', '[\"comida_deliciosa\",\"personal_amable\",\"limpieza\",\"ambiente_agradable\"]'),
(10, 8, NULL, 'product', 39, NULL, 5, 'hhjhjh', 'jhjhjh', NULL, '2025-10-17 11:46:30', '2025-10-17 11:46:30', 'approved', NULL, NULL),
(11, NULL, 3, 'tienda', 39, NULL, 5, 'Que mierda la verdad ', 'nunca compren', NULL, '2025-10-22 12:05:10', '2025-10-22 12:05:10', 'approved', '{\"sabor\":\"4\",\"presentacion\":\"1\",\"temperatura\":\"1\",\"atencion\":\"1\",\"tiempo_entrega\":\"1\",\"limpieza\":\"5\"}', NULL),
(12, NULL, 2, 'tienda', 43, NULL, 2, 'excelente local', 'la vagina elastica que me pedi con vibracion ultrasonica me salio de maravilla  llevo unos maratones dificiles de romper', NULL, '2025-11-25 12:19:16', '2025-11-25 12:19:16', 'approved', '{\"sabor\":\"2\",\"presentacion\":\"2\",\"temperatura\":\"1\",\"atencion\":\"5\",\"tiempo_entrega\":\"2\",\"limpieza\":\"4\"}', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiendas`
--

CREATE TABLE `tiendas` (
  `id` int UNSIGNED NOT NULL,
  `tienda_nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `propietario_nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `direccion` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telefono` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `categoria` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `horario` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('tienda') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tienda',
  `estado` enum('activo','inactivo','pendiente') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pendiente',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'ID de Google OAuth',
  `google_email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Email de Google OAuth',
  `avatar` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'URL del avatar de Google',
  `email_verified` tinyint(1) DEFAULT '0' COMMENT 'Si el email está verificado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tiendas`
--

INSERT INTO `tiendas` (`id`, `tienda_nombre`, `propietario_nombre`, `email`, `password`, `direccion`, `telefono`, `categoria`, `horario`, `role`, `estado`, `created_at`, `updated_at`, `google_id`, `google_email`, `avatar`, `email_verified`) VALUES
(1, 'Animal Cocina', 'Estiven Cano', 'cocineritoalaire@gmail.com', '$2y$10$exWCSosqqAZkAOQvb8tpb.TY86S.RZ.FLh7jfD1JqVlgshyU7jcu6', 'Calle 44 # 31-33', '3007778812', 'Restaurante', '12:00 PM - 8:00 PM', 'tienda', 'activo', '2025-10-02 21:35:18', '2025-10-02 21:37:48', NULL, NULL, NULL, 0),
(2, 'Hector Sex Shop', 'Hector Dario Maya', 'hectordario12@gmail.com', '$2y$10$QiwMqudQBMuTJebJSGZADuahFtCD7HzjCe7QPn/xxX6vt4/So2CKe', 'Calle 44 # 31-35', '3006518821', 'Mercado', '8:00 AM - 8:00 PM', 'tienda', 'activo', '2025-10-16 12:04:06', '2025-10-16 12:04:58', NULL, NULL, NULL, 0),
(3, 'Brosty Pollo', 'Juan Ye West', 'juanfelipee411@gmail.com', '$2y$10$P25FA6pX6iQYfOC48B.BueeJMlf5oPBK1klJqUry15WRJiaB0xP2e', 'Calle 45 # 30-31', '3204117789', 'Restaurante', '12:00 PM - 11:00 PM', 'tienda', 'activo', '2025-10-17 12:07:56', '2025-10-17 12:09:07', NULL, NULL, NULL, 0),
(4, 'Brosty Hermano', 'Juan Ye West Jimenez', 'juan.jimenez@iefedericoozanam.edu.co', '$2y$10$AQO/nPXKczvoMIOVqqv3Oew31dphuMcgaU75FhODQHr99rOOd8Mxa', 'Calle 45 # 30-30', '3204117711', 'Local', '12:00 PM - 11:00 PM', 'tienda', 'activo', '2025-10-17 12:14:10', '2025-10-17 12:14:42', NULL, NULL, NULL, 0),
(5, 'Brosty Bicho', 'Juan Kanye West Jimenez', 'juan.jimenezsolapa@iefedericoozanam.edu.co', '$2y$10$0.WYXDuR4PBrkVlPucT/de3f3h22lImh0HJ2hzqFAVJ3dT9YHQqbe', 'Calle 44 # 31-35', '3204117719', 'Local', '12:00 PM - 11:00 PM', 'tienda', 'pendiente', '2025-10-22 15:11:59', '2025-10-22 15:11:59', NULL, NULL, NULL, 0),
(6, 'Los Pollo Hermanos', 'Jimenez Juancho', 'juanchocarnes@gmail.com', '$2y$10$wX5Awz4qzZSGkGfLBm2J1uFsauQ/z19/QWE7qtPy4xYKvMwZiH3pG', 'Calle 44 # 31-39', '3204117790', 'Local', '12:00 PM - 11:00 PM', 'tienda', 'pendiente', '2025-10-22 15:32:33', '2025-10-22 15:32:33', NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'user',
  `adress` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'ID de Google OAuth',
  `google_email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Email de Google OAuth',
  `avatar` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'URL del avatar de Google',
  `email_verified` tinyint(1) DEFAULT '0' COMMENT 'Si el email está verificado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `adress`, `phone`, `google_id`, `google_email`, `avatar`, `email_verified`) VALUES
(22, 'Carlos Mario Bellaco', 'carlosyepesusma@gmail.com', '$2y$10$sJZggP6J266thP9ojY2z3O1o9d1VfOPFACrngYXcKeIibZH8SBnmG', 'admin', 'Calle 44 #30-14', '2147483647', NULL, NULL, NULL, 0),
(23, 'Claudia Marta Yepe', 'claudiarojasmesa@gmail.com', '$2y$10$q7nMbfIcreVKRS78H7Z0J.80hxvm6OcRY0thON1mYkSIvAPJHQVSO', 'admin', 'Calle 44#34-35', '2147483647', NULL, NULL, NULL, 0),
(24, 'Mateo Yepes Rojas', 'yepeto@gmail.com', '$2y$10$RQQog7Y9mCxeQtcizV1L3uykiuXL1qh2nxw47SmLe3PwaF9Wyw0S.', 'user', 'Calle 44 #31-35', '2147483647', NULL, NULL, NULL, 0),
(25, 'Kanye Jimenez', 'jimenezecheverri@gmail.com', '$2y$10$JA5RD1vYc1ApNB.j7KUS7eVXxrop9CwWTO5gTJrPG1OX6E8ten7bi', 'admin', 'Calle 44 #31-30', '2147483647', NULL, NULL, NULL, 0),
(26, 'KrisRpaso', 'chimbilin@gmail.com', '$2y$10$kMq3nNJRKU67nPOUnIDsPuy3jyACNNVa4iTVhRRfjML50eKpn7C6y', 'user', 'Calle 412#90-89', '3006718829', NULL, NULL, NULL, 0),
(28, 'Juan Felipe JImenez', 'juanfe@gmail.com', '$2y$10$lVbE/6Nc98PnDVtt4otnuOOp.ibl3zqHYPJYWlMtRWFxGCyES/IWO', 'user', 'Calle 44 #31-39', '3006518829', NULL, NULL, NULL, 0),
(29, 'Mateo Yepes Rojas', 'mateoyepesrojas@gmail.com', '$2y$10$ycCFHdrLgs/phRploQDufOdxiFNUIQ3c79c5t/fTtrDrt/A6a.Dla', 'user', 'Calle 44 #31-35', '3006518829', NULL, NULL, NULL, 0),
(30, 'Kris R', 'Kris@gmail.com', '$2y$10$xHhlKMpXpWL9bmLbjh8y3.LM2hZZ4LLEik/WfmTWPUkH5OowofxP2', 'user', 'Calle 78#38-90', '3204118813', NULL, NULL, NULL, 0),
(31, 'Kanye Rojas', 'kanyesitorr2@gmail.com', '$2y$10$GeCYaEU5j9v8kGediPH0jOWDQGWPhcQ/HTiIgITGrobqTrtbQrFI.', 'user', 'calle 32 -33', '3098473629', NULL, NULL, NULL, 0),
(32, 'Monocuca', 'monocuca22@gmail.com', '$2y$10$jySTRd82TdjfODvSBkbpG.Wptqfhz54d4Jga/.X1wYq41C5737xd6', 'user', 'carrera 23 #54-84', '3047492819', NULL, NULL, NULL, 0),
(33, 'HectorD', 'hectormaya@sena.edu.co', '$2y$10$SYul4v5.d9AviGWUkccKQO2PMxfcLmsk6gx5ORsthfQkduQJCkE76', 'user', 'carrera 34 #32-33', '3049576839', NULL, NULL, NULL, 0),
(34, 'Belisario Rojas', 'Belisariobeta18@gmail.com', '$2y$10$0AStiJkQKIe5KOj4XIL27eKFE3ZmctkfpMtMRQ1G4GyuOV2RkL0fm', 'admin', 'Calle 10  # 09-28', '3006518829', NULL, NULL, NULL, 0),
(36, 'Oscarino Usma', 'oscarino1227@gmail.com', '$2y$10$p6yEc4iOf6s1D68EZGCkUu5w0ETwyXOldowJGYxVE5uB5b3Ug/X0W', 'user', 'Calle 44 #31-351', '3006518828', NULL, NULL, NULL, 0),
(37, 'Esteban Betancur', 'matingo12@gmail.com', '$2y$10$aeWcW/8Kgi6MeKSm0eiOu.fRqGdIQFqrklctPIwzWki4whKkcukaW', 'user', 'Calle 10  # 09-28', '3006518825', NULL, NULL, NULL, 0),
(38, 'UsuarioPrueba1759454684', 'prueba1759454684@test.com', '$2y$10$3h61DHEf3vaOa24v.4iAA.VqFOoWZ77KTDiuFMhmak2DBBIJpbTL6', 'user', 'Dirección de prueba 123', '1234567890', NULL, NULL, NULL, 0),
(39, 'Mateo Ye Rojas', 'oscarin1243o@gmail.com', '$2y$10$v35g9YTyGTCqvKjUy/moze6CVmuvEDHAzoY6jjnkw8csvgifPWPwu', 'user', 'Calle 44 #31-90', '3006518890', NULL, NULL, NULL, 0),
(40, 'Juan Felipe Jimenez Echeverri', 'juanfelipej06411@gmail.com', '$2y$10$Fs6CIMwF/9ZujYIYzoZdrOurzXwLlEqXGVRS8cnkg.G2k0ZKDqKyq', 'user', '', '', '103448202979271090866', 'juanfelipej06411@gmail.com', 'https://lh3.googleusercontent.com/a/ACg8ocIviEG1Vh_4ZVjvrtdToPzqFgsoyAGMbFUEQRMba3bQzNpPmN8=s96-c', 1),
(41, 'Deivi Cano', 'mateo.yepes@iefedericoozanam.edu.co', '$2y$10$Vx9mRsBYwsqJPD/M5yYZSuSaKK4A2gdiS5NaiVlmpXfU5PT.g5w5S', 'user', 'Calle 44 # 31-30', '3006518812', NULL, NULL, NULL, 0),
(42, 'Sebas', 'sebas.gf1006@gmail.com', '$2y$10$fj8kgFpsDRoS/j/GB.b1.uvyVP.A4eieHNuFjD6uTORjnpKbdXf3K', 'user', 'cl 65c #72-140', '3226348881', NULL, NULL, NULL, 0),
(43, 'brandgeta707', 'brandonadri03@gmail.com', '$2y$10$tDDBGmsEzG6gClFSKKzHyeuxitZrs/gIxQizoMYtE4PTjmmA2IUt.', 'user', 'crr 28 cll57b', '3042841454', NULL, NULL, NULL, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `tienda_id` (`tienda_id`);

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_producto` (`usuario_id`,`producto_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id_product_id` (`user_id`,`product_id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `created_at` (`created_at`);

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`),
  ADD KEY `created_at` (`created_at`);

--
-- Indices de la tabla `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `token` (`token`);

--
-- Indices de la tabla `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indices de la tabla `tiendas`
--
ALTER TABLE `tiendas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT de la tabla `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `tiendas`
--
ALTER TABLE `tiendas`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_favorites_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
