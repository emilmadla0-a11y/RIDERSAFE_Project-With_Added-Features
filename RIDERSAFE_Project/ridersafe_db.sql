-- RiderSafe Database — Complete & Fixed
-- Import this in phpMyAdmin

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `ridersafe_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ridersafe_db`;

CREATE TABLE `users` (
  `id`           int(11) NOT NULL AUTO_INCREMENT,
  `uid`          varchar(20) DEFAULT NULL,
  `fullname`     varchar(100) NOT NULL,
  `email`        varchar(100) NOT NULL,
  `password`     varchar(255) NOT NULL,
  `account_type` enum('rider','contact') NOT NULL,
  `theme`        varchar(50) DEFAULT 'default',
  `button_label` varchar(50) DEFAULT 'SAFE',
  `created_at`   timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`), UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `rider_settings` (
  `id`                 int(11) NOT NULL AUTO_INCREMENT,
  `rider_id`           int(11) NOT NULL,
  `ping_interval`      int(11) NOT NULL DEFAULT 30,
  `auto_grace_minutes` int(11) DEFAULT 5,
  `system_active`      tinyint(1) DEFAULT 0,
  `last_ping_time`     datetime DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `rider_id` (`rider_id`),
  CONSTRAINT `rs_ibfk_1` FOREIGN KEY (`rider_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `contact_links` (
  `id`         int(11) NOT NULL AUTO_INCREMENT,
  `rider_id`   int(11) NOT NULL,
  `contact_id` int(11) NOT NULL,
  `status`     enum('pending','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`), UNIQUE KEY `unique_link` (`rider_id`,`contact_id`),
  CONSTRAINT `cl_ibfk_1` FOREIGN KEY (`rider_id`)   REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cl_ibfk_2` FOREIGN KEY (`contact_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `pings` (
  `id`         int(11) NOT NULL AUTO_INCREMENT,
  `rider_id`   int(11) NOT NULL,
  `latitude`   decimal(10,8) DEFAULT NULL,
  `longitude`  decimal(11,8) DEFAULT NULL,
  `status`     enum('confirmed','missed','manual_request') NOT NULL,
  `message`    text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`), KEY `rider_id` (`rider_id`),
  CONSTRAINT `p_ibfk_1` FOREIGN KEY (`rider_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `manual_pings` (
  `id`         int(11) NOT NULL AUTO_INCREMENT,
  `rider_id`   int(11) NOT NULL,
  `contact_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  CONSTRAINT `mp_ibfk_1` FOREIGN KEY (`rider_id`)   REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mp_ibfk_2` FOREIGN KEY (`contact_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `notifications` (
  `id`         int(11) NOT NULL AUTO_INCREMENT,
  `user_id`    int(11) NOT NULL,
  `type`       enum('ping_confirmed','ping_missed','manual_ping') NOT NULL,
  `message`    text NOT NULL,
  `is_read`    tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`), KEY `user_id` (`user_id`),
  CONSTRAINT `n_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `login_logs` (
  `id`         int(11) NOT NULL AUTO_INCREMENT,
  `user_id`    int(11) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`), KEY `user_id` (`user_id`),
  CONSTRAINT `ll_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data (password: Password123 for both)
INSERT INTO `users` (`id`,`fullname`,`email`,`password`,`account_type`) VALUES
(1,'Juan Dela Cruz','rider@ridersafe.com','$2y$10$PhpzNMJhFnVK8Di.nMJxWuJkqXXxuaW55ooTMJwpMmykeeJRRDEfK','rider'),
(2,'Maria Dela Cruz','contact@ridersafe.com','$2y$10$PhpzNMJhFnVK8Di.nMJxWuJkqXXxuaW55ooTMJwpMmykeeJRRDEfK','contact');

INSERT INTO `rider_settings` (`rider_id`,`ping_interval`,`auto_grace_minutes`,`system_active`) VALUES (1,30,5,0);
INSERT INTO `contact_links` (`rider_id`,`contact_id`,`status`) VALUES (1,2,'accepted');

COMMIT;
