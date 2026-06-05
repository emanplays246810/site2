-- SokoHub — Vendor Follows Migration
-- Run once in phpMyAdmin → SQL tab

CREATE TABLE IF NOT EXISTS `vendor_follows` (
  `id`         int(11)   NOT NULL AUTO_INCREMENT,
  `user_id`    int(11)   NOT NULL,
  `vendor_id`  int(11)   NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_vendor` (`user_id`,`vendor_id`),
  KEY `vendor_id` (`vendor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
