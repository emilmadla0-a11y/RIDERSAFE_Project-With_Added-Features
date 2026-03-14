-- ============================================================
-- RiderSafe — Button Customization Migration (v2 — SAFE)
-- Works whether you have the old table OR no table at all.
-- Run this in phpMyAdmin SQL tab.
-- ============================================================

USE `ridersafe_db`;

-- Step 1: Create the table if it doesn't exist yet
CREATE TABLE IF NOT EXISTS `button_customization` (
  `id`            int(11)      NOT NULL AUTO_INCREMENT,
  `rider_id`      int(11)      NOT NULL,
  `btn_label`     varchar(12)  NOT NULL DEFAULT 'SAFE',
  `btn_color`     varchar(7)   NOT NULL DEFAULT '#2ecc8a',
  `btn_color2`    varchar(7)            DEFAULT NULL,
  `btn_gradient`  tinyint(1)   NOT NULL DEFAULT 0,
  `btn_size`      enum('small','medium','large') NOT NULL DEFAULT 'medium',
  `sound_enabled` tinyint(1)   NOT NULL DEFAULT 1,
  `press_effect`  enum('pulse','pop','shake','ripple','bounce','flash') NOT NULL DEFAULT 'pulse',
  `updated_at`    timestamp    NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_rider` (`rider_id`),
  CONSTRAINT `bc_ibfk_1` FOREIGN KEY (`rider_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Step 2: Add missing columns if upgrading from v1
-- (These silently do nothing if the column already exists)
ALTER TABLE `button_customization`
  ADD COLUMN IF NOT EXISTS `btn_color2`   varchar(7)  DEFAULT NULL   AFTER `btn_color`,
  ADD COLUMN IF NOT EXISTS `btn_gradient` tinyint(1)  NOT NULL DEFAULT 0 AFTER `btn_color2`,
  ADD COLUMN IF NOT EXISTS `press_effect` enum('pulse','pop','shake','ripple','bounce','flash') NOT NULL DEFAULT 'pulse' AFTER `sound_enabled`;
