-- RiderSafe — Add trip_start_time to rider_settings
-- Run this in phpMyAdmin SQL tab

USE `ridersafe_db`;

ALTER TABLE `rider_settings`
    ADD COLUMN IF NOT EXISTS `trip_start_time` datetime DEFAULT NULL AFTER `last_ping_time`;
