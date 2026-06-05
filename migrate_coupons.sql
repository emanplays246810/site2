-- SokoHub — Coupon System Improvements
-- Run once in phpMyAdmin → SQL tab

-- 1. Add vendor_id (NULL = admin/global coupon, set = vendor-specific)
ALTER TABLE `coupons`
  ADD COLUMN IF NOT EXISTS `vendor_id`          int(11)      DEFAULT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `max_uses_per_user`  int(11)      DEFAULT NULL AFTER `max_uses`,
  ADD COLUMN IF NOT EXISTS `description`        varchar(255) DEFAULT NULL AFTER `code`;

-- 2. Coupon usage log — tracks who used which coupon
CREATE TABLE IF NOT EXISTS `coupon_usage` (
  `id`         int(11)   NOT NULL AUTO_INCREMENT,
  `coupon_id`  int(11)   NOT NULL,
  `user_id`    int(11)   NOT NULL,
  `order_id`   int(11)   DEFAULT NULL,
  `used_at`    timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `coupon_id` (`coupon_id`),
  KEY `user_id`   (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
