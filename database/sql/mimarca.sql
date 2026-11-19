-- =====================================================================
--  Mi Marca - Script de base de datos (MySQL 8)
--  Flujo: el cliente solicita una reservacion y paga con PayPal (sandbox);
--         un empleado aprueba o rechaza la solicitud.
--
--  Equivale a las migraciones de database/migrations. Usar UNO de los dos:
--    - php artisan migrate --seed        (recomendado dentro de Laravel)
--    - este script                       (para crear la BD desde Workbench/phpMyAdmin)
--
--  No incluye las tablas internas de Laravel (cache, jobs, sessions,
--  password_reset_tokens). Solo `users`, porque personas y reservacions
--  tienen llaves foraneas hacia ella.
--  Roles con spatie/laravel-permission: cliente y empleado.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `MiMarca`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `MiMarca`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `role_has_permissions`, `model_has_roles`, `model_has_permissions`,
                     `roles`, `permissions`,
                     `audit_logs`, `detalle_reservacions`, `pagos`, `reservacions`,
                     `productos`, `tipo_productos`, `personas`, `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- users: cuentas de acceso (tabla estandar de Laravel)
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`              VARCHAR(255) NOT NULL,
  `email`             VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password`          VARCHAR(255) NOT NULL,
  `remember_token`    VARCHAR(100) NULL DEFAULT NULL,
  `created_at`        TIMESTAMP NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- personas: datos de clientes y empleados (1:1 opcional con users)
-- ---------------------------------------------------------------------
CREATE TABLE `personas` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`          BIGINT UNSIGNED NULL DEFAULT NULL,
  `es_empleado`      TINYINT(1) NOT NULL DEFAULT 0,
  `es_cliente`       TINYINT(1) NOT NULL DEFAULT 1,
  `primer_nombre`    VARCHAR(100) NOT NULL,
  `segundo_nombre`   VARCHAR(100) NULL DEFAULT NULL,
  `primer_apellido`  VARCHAR(100) NOT NULL,
  `segundo_apellido` VARCHAR(100) NULL DEFAULT NULL,
  `nacionalidad`     VARCHAR(100) NULL DEFAULT NULL,
  `correo`           VARCHAR(320) NOT NULL,
  `telefono`         VARCHAR(30)  NULL DEFAULT NULL,
  `ciudad`           VARCHAR(100) NULL DEFAULT NULL,
  `departamento`     VARCHAR(100) NULL DEFAULT NULL,
  `direccion`        VARCHAR(255) NULL DEFAULT NULL,
  `activo`           TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`       TIMESTAMP NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP NULL DEFAULT NULL,
  `deleted_at`       TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personas_user_id_unique` (`user_id`),
  UNIQUE KEY `personas_correo_unique` (`correo`),
  CONSTRAINT `personas_user_id_foreign` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- tipo_productos: categorias del catalogo
-- ---------------------------------------------------------------------
CREATE TABLE `tipo_productos` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `descripcion` VARCHAR(100) NOT NULL,
  `activo`      TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipo_productos_descripcion_unique` (`descripcion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- productos: paquetes / servicios reservables (precio en HNL)
-- ---------------------------------------------------------------------
CREATE TABLE `productos` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo_producto_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `nombre`           VARCHAR(150) NOT NULL,
  `descripcion`      TEXT NULL,
  `incluye`          JSON NULL,
  `precio`           DECIMAL(10,2) NOT NULL,
  `imagen`           VARCHAR(255) NULL DEFAULT NULL,
  `activo`           TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`       TIMESTAMP NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `productos_nombre_unique` (`nombre`),
  KEY `productos_tipo_producto_id_foreign` (`tipo_producto_id`),
  CONSTRAINT `productos_tipo_producto_id_foreign` FOREIGN KEY (`tipo_producto_id`)
    REFERENCES `tipo_productos` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- reservacions: solicitudes del cliente
--   estado: pendiente_pago | pendiente | aprobada | rechazada | cancelada
-- ---------------------------------------------------------------------
CREATE TABLE `reservacions` (
  `id`                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `persona_id`         BIGINT UNSIGNED NOT NULL,
  `tipo_evento`        VARCHAR(100) NOT NULL,
  `cantidad_invitados` INT UNSIGNED NOT NULL,
  `descripcion`        TEXT NULL,
  `ciudad`             VARCHAR(100) NULL DEFAULT NULL,
  `ubicacion_evento`   VARCHAR(255) NOT NULL,
  `precio_servicio`    DECIMAL(10,2) NOT NULL,
  `fecha_solicitud`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_inicio`       DATETIME NOT NULL,
  `fecha_fin`          DATETIME NOT NULL,
  `estado`             VARCHAR(30) NOT NULL DEFAULT 'pendiente_pago',
  `revisado_por`       BIGINT UNSIGNED NULL DEFAULT NULL,
  `fecha_revision`     DATETIME NULL DEFAULT NULL,
  `motivo_rechazo`     TEXT NULL,
  `activo`             TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`         TIMESTAMP NULL DEFAULT NULL,
  `updated_at`         TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reservacions_persona_id_foreign` (`persona_id`),
  KEY `reservacions_estado_index` (`estado`),
  KEY `reservacions_revisado_por_foreign` (`revisado_por`),
  CONSTRAINT `reservacions_persona_id_foreign` FOREIGN KEY (`persona_id`)
    REFERENCES `personas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `reservacions_revisado_por_foreign` FOREIGN KEY (`revisado_por`)
    REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- pagos: cobros por PayPal (en USD, PayPal no acepta HNL)
--   estado: pendiente | completado | reembolsado | fallido
-- ---------------------------------------------------------------------
CREATE TABLE `pagos` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservacion_id`    BIGINT UNSIGNED NOT NULL,
  `forma_pago`        VARCHAR(30) NOT NULL DEFAULT 'PayPal',
  `paypal_order_id`   VARCHAR(64) NULL DEFAULT NULL,
  `paypal_capture_id` VARCHAR(64) NULL DEFAULT NULL,
  `moneda`            CHAR(3) NOT NULL DEFAULT 'USD',
  `tipo_cambio`       DECIMAL(10,4) NULL DEFAULT NULL,
  `subtotal`          DECIMAL(10,2) NOT NULL,
  `impuesto`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total`             DECIMAL(10,2) NOT NULL,
  `resumen`           TEXT NULL,
  `estado`            VARCHAR(30) NOT NULL DEFAULT 'pendiente',
  `fecha_pago`        DATETIME NULL DEFAULT NULL,
  `fecha_reembolso`   DATETIME NULL DEFAULT NULL,
  `created_at`        TIMESTAMP NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pagos_paypal_order_id_unique` (`paypal_order_id`),
  KEY `pagos_reservacion_id_foreign` (`reservacion_id`),
  KEY `pagos_estado_index` (`estado`),
  CONSTRAINT `pagos_reservacion_id_foreign` FOREIGN KEY (`reservacion_id`)
    REFERENCES `reservacions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- detalle_reservacions: paquetes incluidos en cada reservacion
-- ---------------------------------------------------------------------
CREATE TABLE `detalle_reservacions` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservacion_id`  BIGINT UNSIGNED NOT NULL,
  `producto_id`     BIGINT UNSIGNED NOT NULL,
  `cantidad`        INT UNSIGNED NOT NULL DEFAULT 1,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal`        DECIMAL(10,2) NOT NULL,
  `created_at`      TIMESTAMP NULL DEFAULT NULL,
  `updated_at`      TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `detalle_reservacions_reservacion_id_producto_id_unique` (`reservacion_id`, `producto_id`),
  KEY `detalle_reservacions_producto_id_foreign` (`producto_id`),
  CONSTRAINT `detalle_reservacions_reservacion_id_foreign` FOREIGN KEY (`reservacion_id`)
    REFERENCES `reservacions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detalle_reservacions_producto_id_foreign` FOREIGN KEY (`producto_id`)
    REFERENCES `productos` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- audit_logs: bitacora (la llenan los triggers de abajo)
-- ---------------------------------------------------------------------
CREATE TABLE `audit_logs` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `table_name`  VARCHAR(64) NULL DEFAULT NULL,
  `action_type` VARCHAR(10) NULL DEFAULT NULL,
  `old_data`    JSON NULL,
  `new_data`    JSON NULL,
  `executed_by` BIGINT UNSIGNED NULL DEFAULT NULL,   -- users.id (sin FK a proposito)
  `created_at`  TIMESTAMP NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_table_name_index` (`table_name`),
  KEY `audit_logs_executed_by_index` (`executed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Roles y permisos (spatie/laravel-permission)
-- model_has_roles.model_type = 'App\\Models\\User', model_id = users.id
-- =====================================================================
CREATE TABLE `permissions` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `model_type`    VARCHAR(255) NOT NULL,
  `model_id`      BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `model_id`, `model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`)
    REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_roles` (
  `role_id`    BIGINT UNSIGNED NOT NULL,
  `model_type` VARCHAR(255) NOT NULL,
  `model_id`   BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `model_id`, `model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`)
    REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `role_id`       BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`)
    REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`)
    REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Triggers de auditoria
-- La aplicacion debe ejecutar  SET @mi_marca_user_id = <users.id>  por
-- conexion; si no se asigna, executed_by queda NULL.
-- =====================================================================
DELIMITER $$

-- personas ------------------------------------------------------------
CREATE TRIGGER `trg_audit_personas_insert` AFTER INSERT ON `personas` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('personas', 'INSERT', NULL,
    JSON_OBJECT('id', NEW.`id`, 'user_id', NEW.`user_id`, 'es_empleado', NEW.`es_empleado`, 'es_cliente', NEW.`es_cliente`,
      'primer_nombre', NEW.`primer_nombre`, 'segundo_nombre', NEW.`segundo_nombre`, 'primer_apellido', NEW.`primer_apellido`,
      'segundo_apellido', NEW.`segundo_apellido`, 'nacionalidad', NEW.`nacionalidad`, 'correo', NEW.`correo`,
      'telefono', NEW.`telefono`, 'ciudad', NEW.`ciudad`, 'departamento', NEW.`departamento`, 'direccion', NEW.`direccion`,
      'activo', NEW.`activo`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`, 'deleted_at', NEW.`deleted_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_personas_update` AFTER UPDATE ON `personas` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('personas', 'UPDATE',
    JSON_OBJECT('id', OLD.`id`, 'user_id', OLD.`user_id`, 'es_empleado', OLD.`es_empleado`, 'es_cliente', OLD.`es_cliente`,
      'primer_nombre', OLD.`primer_nombre`, 'segundo_nombre', OLD.`segundo_nombre`, 'primer_apellido', OLD.`primer_apellido`,
      'segundo_apellido', OLD.`segundo_apellido`, 'nacionalidad', OLD.`nacionalidad`, 'correo', OLD.`correo`,
      'telefono', OLD.`telefono`, 'ciudad', OLD.`ciudad`, 'departamento', OLD.`departamento`, 'direccion', OLD.`direccion`,
      'activo', OLD.`activo`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`, 'deleted_at', OLD.`deleted_at`),
    JSON_OBJECT('id', NEW.`id`, 'user_id', NEW.`user_id`, 'es_empleado', NEW.`es_empleado`, 'es_cliente', NEW.`es_cliente`,
      'primer_nombre', NEW.`primer_nombre`, 'segundo_nombre', NEW.`segundo_nombre`, 'primer_apellido', NEW.`primer_apellido`,
      'segundo_apellido', NEW.`segundo_apellido`, 'nacionalidad', NEW.`nacionalidad`, 'correo', NEW.`correo`,
      'telefono', NEW.`telefono`, 'ciudad', NEW.`ciudad`, 'departamento', NEW.`departamento`, 'direccion', NEW.`direccion`,
      'activo', NEW.`activo`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`, 'deleted_at', NEW.`deleted_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_personas_delete` AFTER DELETE ON `personas` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('personas', 'DELETE',
    JSON_OBJECT('id', OLD.`id`, 'user_id', OLD.`user_id`, 'es_empleado', OLD.`es_empleado`, 'es_cliente', OLD.`es_cliente`,
      'primer_nombre', OLD.`primer_nombre`, 'segundo_nombre', OLD.`segundo_nombre`, 'primer_apellido', OLD.`primer_apellido`,
      'segundo_apellido', OLD.`segundo_apellido`, 'nacionalidad', OLD.`nacionalidad`, 'correo', OLD.`correo`,
      'telefono', OLD.`telefono`, 'ciudad', OLD.`ciudad`, 'departamento', OLD.`departamento`, 'direccion', OLD.`direccion`,
      'activo', OLD.`activo`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`, 'deleted_at', OLD.`deleted_at`),
    NULL, @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

-- productos -----------------------------------------------------------
CREATE TRIGGER `trg_audit_productos_insert` AFTER INSERT ON `productos` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('productos', 'INSERT', NULL,
    JSON_OBJECT('id', NEW.`id`, 'tipo_producto_id', NEW.`tipo_producto_id`, 'nombre', NEW.`nombre`,
      'descripcion', NEW.`descripcion`, 'incluye', NEW.`incluye`, 'precio', NEW.`precio`, 'imagen', NEW.`imagen`,
      'activo', NEW.`activo`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_productos_update` AFTER UPDATE ON `productos` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('productos', 'UPDATE',
    JSON_OBJECT('id', OLD.`id`, 'tipo_producto_id', OLD.`tipo_producto_id`, 'nombre', OLD.`nombre`,
      'descripcion', OLD.`descripcion`, 'incluye', OLD.`incluye`, 'precio', OLD.`precio`, 'imagen', OLD.`imagen`,
      'activo', OLD.`activo`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`),
    JSON_OBJECT('id', NEW.`id`, 'tipo_producto_id', NEW.`tipo_producto_id`, 'nombre', NEW.`nombre`,
      'descripcion', NEW.`descripcion`, 'incluye', NEW.`incluye`, 'precio', NEW.`precio`, 'imagen', NEW.`imagen`,
      'activo', NEW.`activo`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_productos_delete` AFTER DELETE ON `productos` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('productos', 'DELETE',
    JSON_OBJECT('id', OLD.`id`, 'tipo_producto_id', OLD.`tipo_producto_id`, 'nombre', OLD.`nombre`,
      'descripcion', OLD.`descripcion`, 'incluye', OLD.`incluye`, 'precio', OLD.`precio`, 'imagen', OLD.`imagen`,
      'activo', OLD.`activo`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`),
    NULL, @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

-- reservacions --------------------------------------------------------
CREATE TRIGGER `trg_audit_reservacions_insert` AFTER INSERT ON `reservacions` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('reservacions', 'INSERT', NULL,
    JSON_OBJECT('id', NEW.`id`, 'persona_id', NEW.`persona_id`, 'tipo_evento', NEW.`tipo_evento`,
      'cantidad_invitados', NEW.`cantidad_invitados`, 'descripcion', NEW.`descripcion`, 'ciudad', NEW.`ciudad`,
      'ubicacion_evento', NEW.`ubicacion_evento`, 'precio_servicio', NEW.`precio_servicio`,
      'fecha_solicitud', NEW.`fecha_solicitud`, 'fecha_inicio', NEW.`fecha_inicio`, 'fecha_fin', NEW.`fecha_fin`,
      'estado', NEW.`estado`, 'revisado_por', NEW.`revisado_por`, 'fecha_revision', NEW.`fecha_revision`,
      'motivo_rechazo', NEW.`motivo_rechazo`, 'activo', NEW.`activo`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_reservacions_update` AFTER UPDATE ON `reservacions` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('reservacions', 'UPDATE',
    JSON_OBJECT('id', OLD.`id`, 'persona_id', OLD.`persona_id`, 'tipo_evento', OLD.`tipo_evento`,
      'cantidad_invitados', OLD.`cantidad_invitados`, 'descripcion', OLD.`descripcion`, 'ciudad', OLD.`ciudad`,
      'ubicacion_evento', OLD.`ubicacion_evento`, 'precio_servicio', OLD.`precio_servicio`,
      'fecha_solicitud', OLD.`fecha_solicitud`, 'fecha_inicio', OLD.`fecha_inicio`, 'fecha_fin', OLD.`fecha_fin`,
      'estado', OLD.`estado`, 'revisado_por', OLD.`revisado_por`, 'fecha_revision', OLD.`fecha_revision`,
      'motivo_rechazo', OLD.`motivo_rechazo`, 'activo', OLD.`activo`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`),
    JSON_OBJECT('id', NEW.`id`, 'persona_id', NEW.`persona_id`, 'tipo_evento', NEW.`tipo_evento`,
      'cantidad_invitados', NEW.`cantidad_invitados`, 'descripcion', NEW.`descripcion`, 'ciudad', NEW.`ciudad`,
      'ubicacion_evento', NEW.`ubicacion_evento`, 'precio_servicio', NEW.`precio_servicio`,
      'fecha_solicitud', NEW.`fecha_solicitud`, 'fecha_inicio', NEW.`fecha_inicio`, 'fecha_fin', NEW.`fecha_fin`,
      'estado', NEW.`estado`, 'revisado_por', NEW.`revisado_por`, 'fecha_revision', NEW.`fecha_revision`,
      'motivo_rechazo', NEW.`motivo_rechazo`, 'activo', NEW.`activo`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_reservacions_delete` AFTER DELETE ON `reservacions` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('reservacions', 'DELETE',
    JSON_OBJECT('id', OLD.`id`, 'persona_id', OLD.`persona_id`, 'tipo_evento', OLD.`tipo_evento`,
      'cantidad_invitados', OLD.`cantidad_invitados`, 'descripcion', OLD.`descripcion`, 'ciudad', OLD.`ciudad`,
      'ubicacion_evento', OLD.`ubicacion_evento`, 'precio_servicio', OLD.`precio_servicio`,
      'fecha_solicitud', OLD.`fecha_solicitud`, 'fecha_inicio', OLD.`fecha_inicio`, 'fecha_fin', OLD.`fecha_fin`,
      'estado', OLD.`estado`, 'revisado_por', OLD.`revisado_por`, 'fecha_revision', OLD.`fecha_revision`,
      'motivo_rechazo', OLD.`motivo_rechazo`, 'activo', OLD.`activo`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`),
    NULL, @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

-- pagos ---------------------------------------------------------------
CREATE TRIGGER `trg_audit_pagos_insert` AFTER INSERT ON `pagos` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('pagos', 'INSERT', NULL,
    JSON_OBJECT('id', NEW.`id`, 'reservacion_id', NEW.`reservacion_id`, 'forma_pago', NEW.`forma_pago`,
      'paypal_order_id', NEW.`paypal_order_id`, 'paypal_capture_id', NEW.`paypal_capture_id`, 'moneda', NEW.`moneda`,
      'tipo_cambio', NEW.`tipo_cambio`, 'subtotal', NEW.`subtotal`, 'impuesto', NEW.`impuesto`, 'total', NEW.`total`,
      'resumen', NEW.`resumen`, 'estado', NEW.`estado`, 'fecha_pago', NEW.`fecha_pago`,
      'fecha_reembolso', NEW.`fecha_reembolso`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_pagos_update` AFTER UPDATE ON `pagos` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('pagos', 'UPDATE',
    JSON_OBJECT('id', OLD.`id`, 'reservacion_id', OLD.`reservacion_id`, 'forma_pago', OLD.`forma_pago`,
      'paypal_order_id', OLD.`paypal_order_id`, 'paypal_capture_id', OLD.`paypal_capture_id`, 'moneda', OLD.`moneda`,
      'tipo_cambio', OLD.`tipo_cambio`, 'subtotal', OLD.`subtotal`, 'impuesto', OLD.`impuesto`, 'total', OLD.`total`,
      'resumen', OLD.`resumen`, 'estado', OLD.`estado`, 'fecha_pago', OLD.`fecha_pago`,
      'fecha_reembolso', OLD.`fecha_reembolso`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`),
    JSON_OBJECT('id', NEW.`id`, 'reservacion_id', NEW.`reservacion_id`, 'forma_pago', NEW.`forma_pago`,
      'paypal_order_id', NEW.`paypal_order_id`, 'paypal_capture_id', NEW.`paypal_capture_id`, 'moneda', NEW.`moneda`,
      'tipo_cambio', NEW.`tipo_cambio`, 'subtotal', NEW.`subtotal`, 'impuesto', NEW.`impuesto`, 'total', NEW.`total`,
      'resumen', NEW.`resumen`, 'estado', NEW.`estado`, 'fecha_pago', NEW.`fecha_pago`,
      'fecha_reembolso', NEW.`fecha_reembolso`, 'created_at', NEW.`created_at`, 'updated_at', NEW.`updated_at`),
    @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

CREATE TRIGGER `trg_audit_pagos_delete` AFTER DELETE ON `pagos` FOR EACH ROW
BEGIN
  INSERT INTO `audit_logs` (`table_name`, `action_type`, `old_data`, `new_data`, `executed_by`, `created_at`, `updated_at`)
  VALUES ('pagos', 'DELETE',
    JSON_OBJECT('id', OLD.`id`, 'reservacion_id', OLD.`reservacion_id`, 'forma_pago', OLD.`forma_pago`,
      'paypal_order_id', OLD.`paypal_order_id`, 'paypal_capture_id', OLD.`paypal_capture_id`, 'moneda', OLD.`moneda`,
      'tipo_cambio', OLD.`tipo_cambio`, 'subtotal', OLD.`subtotal`, 'impuesto', OLD.`impuesto`, 'total', OLD.`total`,
      'resumen', OLD.`resumen`, 'estado', OLD.`estado`, 'fecha_pago', OLD.`fecha_pago`,
      'fecha_reembolso', OLD.`fecha_reembolso`, 'created_at', OLD.`created_at`, 'updated_at', OLD.`updated_at`),
    NULL, @mi_marca_user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
END$$

DELIMITER ;

-- =====================================================================
-- Datos iniciales
-- =====================================================================
INSERT INTO `roles` (`name`, `guard_name`, `created_at`, `updated_at`) VALUES
  ('cliente',  'web', NOW(), NOW()),
  ('empleado', 'web', NOW(), NOW());

-- Categorias y paquetes del prototipo
INSERT INTO `tipo_productos` (`descripcion`, `created_at`, `updated_at`) VALUES
  ('Ambientación de eventos', NOW(), NOW()),
  ('Activaciones BTL',        NOW(), NOW()),
  ('Material POP & Displays', NOW(), NOW()),
  ('Merchandising',           NOW(), NOW());

INSERT INTO `productos` (`tipo_producto_id`, `nombre`, `descripcion`, `incluye`, `precio`, `created_at`, `updated_at`) VALUES
  ((SELECT `id` FROM `tipo_productos` WHERE `descripcion` = 'Ambientación de eventos'),
   'Ambientación Hortensia',
   'Paquete de ambientación para eventos pequeños y medianos.',
   JSON_ARRAY('Decorador x1', 'Visita de inspección', 'Planificación del espacio', 'Presupuesto',
              'Plano del evento 3D', 'Confección de la decoración',
              'Personal de montaje y desmontaje x1', 'Traslados del mobiliario'),
   3000.00, NOW(), NOW()),
  ((SELECT `id` FROM `tipo_productos` WHERE `descripcion` = 'Ambientación de eventos'),
   'Ambientación Orquídea',
   'Paquete de ambientación completo con compras y florista.',
   JSON_ARRAY('Decorador x1', 'Visita de inspección', 'Planificación del espacio', 'Presupuesto',
              'Plano del evento 3D', 'Confección de la decoración',
              'Personal de montaje y desmontaje x2', 'Traslados del mobiliario', 'Compras', 'Florista'),
   6000.00, NOW(), NOW());
