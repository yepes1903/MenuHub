-- --------------------------------------------------------
--
-- Estructura de tabla para la tabla `payments`
-- Esta tabla almacena los registros de pagos realizados
--

CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('approved','declined','pending') NOT NULL DEFAULT 'approved',
  `card_brand` varchar(32) DEFAULT NULL,
  `card_last4` varchar(4) DEFAULT NULL,
  `authorization_code` varchar(32) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




