
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT '0',
  `guest_id` int DEFAULT '0',
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `firstname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dial_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
DROP TABLE IF EXISTS `admin_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT '0',
  `guest_id` int NOT NULL DEFAULT '0',
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `click_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `admin_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_notifications` ENABLE KEYS */;
DROP TABLE IF EXISTS `admin_password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_password_resets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `admin_password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_password_resets` ENABLE KEYS */;
DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`,`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
DROP TABLE IF EXISTS `attribute_value_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attribute_value_product` (
  `product_id` int unsigned NOT NULL DEFAULT '0',
  `attribute_value_id` int unsigned NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `attribute_value_product` DISABLE KEYS */;
/*!40000 ALTER TABLE `attribute_value_product` ENABLE KEYS */;
DROP TABLE IF EXISTS `attribute_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attribute_values` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attribute_id` int unsigned NOT NULL DEFAULT '0',
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_pre_selected` tinyint(1) NOT NULL DEFAULT '0',
  `image` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `attribute_values` DISABLE KEYS */;
/*!40000 ALTER TABLE `attribute_values` ENABLE KEYS */;
DROP TABLE IF EXISTS `attributes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attributes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `control_type` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_global` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `attributes` DISABLE KEYS */;
/*!40000 ALTER TABLE `attributes` ENABLE KEYS */;
DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_popular` tinyint NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
DROP TABLE IF EXISTS `campaign_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaign_category` (
  `campaign_id` int NOT NULL,
  `category_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `campaign_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `campaign_category` ENABLE KEYS */;
DROP TABLE IF EXISTS `campaign_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaign_product` (
  `campaign_id` int NOT NULL DEFAULT '0',
  `product_id` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `campaign_product` DISABLE KEYS */;
/*!40000 ALTER TABLE `campaign_product` ENABLE KEYS */;
DROP TABLE IF EXISTS `campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaigns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `discount_type` tinyint(1) NOT NULL COMMENT '	1=percent, 2=fixed_cart, 3=fixed_product	',
  `amount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `banner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_at` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'active=1,0=inactive',
  `show_on_section` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `campaigns` DISABLE KEYS */;
/*!40000 ALTER TABLE `campaigns` ENABLE KEYS */;
DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `session_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` bigint unsigned NOT NULL,
  `variation_id` bigint unsigned DEFAULT NULL,
  `variation_attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `original_price` decimal(28,8) DEFAULT NULL,
  `offer_discount` decimal(28,8) DEFAULT NULL,
  `offer_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_user_id_index` (`user_id`),
  KEY `carts_session_id_index` (`session_id`),
  KEY `carts_variation_id_index` (`variation_id`),
  KEY `carts_offer_id_index` (`offer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `position` int unsigned DEFAULT NULL,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `show_in_navbar` tinyint(1) NOT NULL DEFAULT '0',
  `is_top` tinyint NOT NULL DEFAULT '0',
  `is_popular` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
DROP TABLE IF EXISTS `category_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `category_product` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned DEFAULT '0',
  `product_id` int unsigned DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `category_product` DISABLE KEYS */;
/*!40000 ALTER TABLE `category_product` ENABLE KEYS */;
DROP TABLE IF EXISTS `coupon_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_category` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` int NOT NULL,
  `category_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `coupon_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_category` ENABLE KEYS */;
DROP TABLE IF EXISTS `coupon_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_product` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `coupon_product` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_product` ENABLE KEYS */;
DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_usages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL DEFAULT '0',
  `coupon_id` int NOT NULL,
  `order_id` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` tinyint(1) NOT NULL COMMENT '1=percent,2=fixed_cart,fixed_product=3',
  `amount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `max_discount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=enabled, 0=disabled',
  `expiry_date` date DEFAULT NULL,
  `limit_per_coupon` int DEFAULT NULL COMMENT 'How many times the coupon can be used, leave it empty for unlimited uses',
  `limit_per_customer` int DEFAULT NULL COMMENT 'How many times the coupon can be used by a particular customer, leave it empty for unlimited uses',
  `minimum_spend` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `maximum_spend` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `total_uses` int NOT NULL DEFAULT '0',
  `exclude_sale_items` tinyint(1) NOT NULL DEFAULT '0',
  `exclude_offers` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
DROP TABLE IF EXISTS `deposits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT '0',
  `guest_id` int DEFAULT '0',
  `order_id` int unsigned DEFAULT '0',
  `method_code` int unsigned NOT NULL DEFAULT '0',
  `amount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `method_currency` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `charge` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `rate` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `final_amount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `btc_amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btc_wallet` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trx` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_try` int NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1=>success, 2=>pending, 3=>cancel',
  `from_api` tinyint(1) NOT NULL DEFAULT '0',
  `is_web` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'This will be 1 if the request is from NextJs application',
  `admin_feedback` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `success_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `failed_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_cron` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `deposits` DISABLE KEYS */;
/*!40000 ALTER TABLE `deposits` ENABLE KEYS */;
DROP TABLE IF EXISTS `device_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT '0',
  `is_app` tinyint(1) NOT NULL DEFAULT '0',
  `token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `device_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `device_tokens` ENABLE KEYS */;
DROP TABLE IF EXISTS `extensions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `extensions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `act` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `script` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `shortcode` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'object',
  `support` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'help section',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=>enable, 2=>disable',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `extensions` DISABLE KEYS */;
/*!40000 ALTER TABLE `extensions` ENABLE KEYS */;
DROP TABLE IF EXISTS `forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `forms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `act` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `form_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `forms` DISABLE KEYS */;
/*!40000 ALTER TABLE `forms` ENABLE KEYS */;
DROP TABLE IF EXISTS `frontends`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `frontends` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `data_keys` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `seo_content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tempname` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `frontends` DISABLE KEYS */;
INSERT INTO `frontends` VALUES (2,'cookie.data','{\"short_desc\":\"We may use cookies or any other tracking technologies when you visit our website, including any other media form, mobile website, or mobile application related or connected to help customize the Site and improve your experience.\",\"description\":\"<div class=\\\"cookie-data\\\">\\r\\n                        <div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">Cookie Policy<\\/h5>\\r\\n\\r\\n<p>This Cookie Policy explains how to use cookies and similar technologies to recognize you when you visit our website. It explains what these technologies are and why we use them, as well as your rights to control our use of them.<\\/p>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">What are cookies?<\\/h5>\\r\\n\\r\\n<p>Cookies are small pieces of data stored on your computer or mobile device when you visit a website. Cookies are widely used by website owners to make their websites work, or to work more efficiently, as well as to provide reporting information.<\\/p>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">Why do we use cookies?<\\/h5>\\r\\n\\r\\n<p>We use cookies for several reasons. Some cookies are required for technical reasons for our Website to operate, and we refer to these as \\\"essential\\\" or \\\"strictly necessary\\\" cookies. Other cookies enable us to track and target the interests of our users to enhance the experience on our Website. Third parties serve cookies through our Website for advertising, analytics, and other purposes.<\\/p>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">What types of cookies do we use?<\\/h5>\\r\\n\\r\\n<div>\\r\\n    <ul>\\r\\n        <li>\\r\\n            Essential Website Cookies:\\r\\n            These cookies are strictly necessary to provide you with services available through our Website and to use some of its features.\\r\\n        <\\/li>\\r\\n        <li>\\r\\n            Analytics and Performance Cookies:\\r\\n            These cookies allow us to count visits and traffic sources to measure and improve our Website\'s performance.\\r\\n        <\\/li>\\r\\n        <li>\\r\\n            Advertising Cookies:\\r\\n            These cookies make advertising messages more relevant to you and your interests. They perform functions like preventing the same ad from continuously reappearing, ensuring that ads are properly displayed, and in some cases selecting advertisements that are based on your interests.\\r\\n        <\\/li>\\r\\n    <\\/ul>\\r\\n<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">Data Collected by Cookies<\\/h5>\\r\\n<p>Cookies may collect various types of data, including but not limited to:<\\/p>\\r\\n<ul>\\r\\n    <li>IP addresses<\\/li>\\r\\n    <li>Browser and device information<\\/li>\\r\\n    <li>Referring website addresses<\\/li>\\r\\n    <li>Pages visited on our website<\\/li>\\r\\n<\\/ul>\\r\\n\\r\\n<\\/div>\\r\\n\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">How We Use Collected Data<\\/h5>\\r\\n\\r\\n<p>We may use data collected by cookies for the following purposes:<\\/p>\\r\\n<ul>\\r\\n    <li>To personalize your experience on our website<\\/li>\\r\\n    <li>To improve our website\'s functionality and performance<\\/li>\\r\\n    <li>To analyze trends and gather demographic information about our user base<\\/li>\\r\\n    <li>To deliver targeted advertising based on your interests<\\/li>\\r\\n<\\/ul>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    \\r\\n<h5 class=\\\"mb-3\\\">Third-party cookies<\\/h5>\\r\\n\\r\\n<p>In addition to our cookies, we may also use various third-party cookies to report usage statistics of our Website, deliver advertisements on and through our Website, and so on.<\\/p>\\r\\n\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">How can we control cookies?<\\/h5>\\r\\n\\r\\n<p>You have the right to decide whether to accept or reject cookies. You can exercise your cookie preferences by clicking on the \\\"Cookie Settings\\\" link in the footer of our website. You can also set or amend your web browser controls to accept or refuse cookies. If you choose to reject cookies, you may still use our Website though your access to some functionality and areas of our Website may be restricted.<\\/p>\\r\\n<\\/div>\\r\\n\\r\\n<div>\\r\\n    <h5 class=\\\"mb-3\\\">Changes to our Cookie Policy<\\/h5>\\r\\n\\r\\n<p>We may update our Cookie Policy from time to time. We will notify you of any changes by posting the new Cookie Policy on this page.<\\/p>\\r\\n<\\/div>                    <\\/div>\",\"status\":1}',NULL,NULL,NULL,'2020-07-04 17:42:52','2026-03-16 01:38:17'),(3,'maintenance.data','{\"description\":\"<div class=\\\"mb-5\\\" style=\\\"font-family: Nunito, sans-serif; margin-bottom: 3rem !important;\\\"><h3 class=\\\"mb-3\\\" style=\\\"text-align: center; font-weight: 600; line-height: 1.3; font-size: 24px; font-family: Exo, sans-serif;\\\"><font color=\\\"#ff0000\\\">THE SITE IS UNDER MAINTENANCE<\\/font><\\/h3><p class=\\\"font-18\\\" style=\\\"color: rgb(111, 111, 111); text-align: center; margin-right: 0px; margin-left: 0px; font-size: 18px !important;\\\">We\'re just tuning up a few things.We apologize for the inconvenience but Front is currently undergoing planned maintenance. Thanks for your patience.<\\/p><\\/div>\",\"image\":\"6603c203472ad1711522307.png\"}',NULL,NULL,NULL,'2020-07-04 17:42:52','2024-03-27 00:51:47'),(4,'kyc.content','{\"required\":\"Complete KYC to unlock the full potential of our platform! KYC helps us verify your identity and keep things secure. It is quick and easy just follow the on-screen instructions. Get started with KYC verification now!\",\"pending\":\"Your KYC verification is being reviewed. We might need some additional information. You will get an email update soon. In the meantime, explore our platform with limited features.\"}',NULL,'basic','','2024-04-25 00:35:35','2024-04-25 00:35:35'),(5,'kyc.content','{\"required\":\"Complete KYC to unlock the full potential of our platform! KYC helps us verify your identity and keep things secure. It is quick and easy just follow the on-screen instructions. Get started with KYC verification now!\",\"pending\":\"Your KYC verification is being reviewed. We might need some additional information. You will get an email update soon. In the meantime, explore our platform with limited features.\",\"reject\":\"We regret to inform you that the Know Your Customer (KYC) information provided has been reviewed and unfortunately, it has not met our verification standards.\"}',NULL,'basic','','2024-04-25 00:40:29','2024-04-25 00:40:29'),(6,'register_disable.content','{\"has_image\":\"1\",\"heading\":\"Registration Currently Disabled\",\"subheading\":\"Page you are looking for doesn\'t exit or an other error occurred or temporarily unavailable.\",\"button_name\":\"Go to Home\",\"button_url\":\"#\",\"image\":\"6909f956d93a41762261334.png\"}',NULL,'basic','','2024-05-06 23:23:12','2025-11-04 01:02:14'),(21,'social_icon.element','{\"title\":\"Instagram\",\"social_icon\":\"<i class=\\\"lab la-instagram\\\"><\\/i>\",\"url\":\"https:\\/\\/www.instagram.com\\/\"}',NULL,'basic','','2025-10-24 18:34:52','2026-03-13 08:47:38'),(22,'social_icon.element','{\"title\":\"Twitter\",\"social_icon\":\"<i class=\\\"icon-20\\\"><\\/i>\",\"url\":\"https:\\/\\/x.com\"}',NULL,'basic','','2025-10-24 18:35:15','2026-03-13 08:53:17'),(23,'social_icon.element','{\"title\":\"Linkedin\",\"social_icon\":\"<i class=\\\"icon-19\\\"><\\/i>\",\"url\":\"https:\\/\\/www.linkedin.com\\/\"}',NULL,'basic','','2025-10-24 18:35:48','2026-03-13 08:53:02'),(24,'social_icon.element','{\"title\":\"Facebook\",\"social_icon\":\"<i class=\\\"icon-18\\\"><\\/i>\",\"url\":\"https:\\/\\/www.facebook.com\\/\"}',NULL,'basic','','2025-10-24 18:36:13','2026-03-13 08:46:51'),(27,'policy_pages.element','{\"title\":\"Return Policy\",\"details\":\"<div class=\\\"policy-data\\\">\\r\\n                        <div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">Introduction<\\/h5>\\r\\n        <p>\\r\\n            This Privacy Policy describes how we collect, use, and disclose information, including personal information, in connection with your use of our website, services, features, mobile applications, communications, and related online tools. It also explains your rights, choices, data protection measures, and how we ensure transparency, security, and compliance with applicable privacy laws and regulations across all our digital platforms.\\r\\n        <\\/p>\\r\\n<\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">Information We Collect<\\/h5>\\r\\n        <p>We collect two main types of information on the Website:<\\/p>\\r\\n        <ul>\\r\\n            <li><p>Personal Information: This includes data that can identify you as an individual, such as your name, email address, phone number, or mailing address. We only collect this information when you voluntarily provide it to us, like signing up for a newsletter, contacting us through a form, or making a purchase.<\\/p><\\/li>\\r\\n            <li><p>Non-Personal Information: This data cannot be used to identify you directly. It includes details like your browser type, device type, operating system, IP address, browsing activity, and usage statistics. We collect this information automatically through cookies and other tracking technologies.<\\/p><\\/li>\\r\\n        <\\/ul>\\r\\n        <\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">How We Use Information<\\/h5>\\r\\n        <p>The information we collect allows us to:<\\/p>\\r\\n        <ul>\\r\\n            <li>Operate and maintain the Website effectively.<\\/li>\\r\\n            <li>Send you newsletters or marketing communications, but only with your consent.<\\/li>\\r\\n            <li>Respond to your inquiries and fulfill your requests.<\\/li>\\r\\n            <li>Improve the Website and your user experience.<\\/li>\\r\\n        <\\/ul>\\r\\n        <\\/div>\\r\\n\\r\\n       <div class=\\\"mb-5\\\">\\r\\n         <h5 class=\\\"mb-3\\\">Sharing of Information<\\/h5>\\r\\n        <p>We may share your information with trusted third-party service providers who assist us in operating the Website and delivering our services. These providers are obligated by contract to keep your information confidential and use it only for the specific purposes we disclose it for.<\\/p>\\r\\n        <p>We will never share your personal information with any third parties for marketing purposes without your explicit consent.<\\/p>\\r\\n       <\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">Data Retention<\\/h5>\\r\\n        <p>We retain your personal information only for as long as necessary to fulfill the purposes it was collected for. We may retain it for longer periods only if required or permitted by law, to resolve disputes, enforce our agreements, maintain security, or comply with legal, regulatory, and business continuity obligations.<\\/p>\\r\\n        <\\/div>\\r\\n\\r\\n      <div class=\\\"mb-5\\\">\\r\\n          <h5 class=\\\"mb-3\\\">Security Measures<\\/h5>\\r\\n        <p>We take reasonable precautions to protect your information from unauthorized access, disclosure, alteration, or destruction. However, complete security cannot be guaranteed for any website or internet transmission.<\\/p>\\r\\n\\r\\n      <\\/div>\\r\\n\\r\\n      <div>\\r\\n        <h5 class=\\\"mb-3\\\">Changes to this Privacy Policy<\\/h5>\\r\\n        <p>We may update this Privacy Policy periodically. We will notify you of any changes by posting the revised policy on the Website. We recommend reviewing this policy regularly to stay informed of any updates. This is a sample policy and may need adjustments to comply with specific laws and reflect your website\'s unique data practices. Consider consulting with a legal professional to ensure your policy is fully compliant.<\\/p>\\r\\n      <\\/div>                    <\\/div>\"}',NULL,'basic','return-policy','2025-10-24 19:17:13','2026-03-16 01:34:18'),(28,'policy_pages.element','{\"title\":\"Terms of Service\",\"details\":\"<div class=\\\"policy-data\\\">\\r\\n                        <div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">Introduction<\\/h5>\\r\\n        <p>\\r\\n            This Privacy Policy describes how we collect, use, and disclose information, including personal information, in connection with your use of our website, services, features, mobile applications, communications, and related online tools. It also explains your rights, choices, data protection measures, and how we ensure transparency, security, and compliance with applicable privacy laws and regulations across all our digital platforms.\\r\\n        <\\/p>\\r\\n<\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">Information We Collect<\\/h5>\\r\\n        <p>We collect two main types of information on the Website:<\\/p>\\r\\n        <ul>\\r\\n            <li><p>Personal Information: This includes data that can identify you as an individual, such as your name, email address, phone number, or mailing address. We only collect this information when you voluntarily provide it to us, like signing up for a newsletter, contacting us through a form, or making a purchase.<\\/p><\\/li>\\r\\n            <li><p>Non-Personal Information: This data cannot be used to identify you directly. It includes details like your browser type, device type, operating system, IP address, browsing activity, and usage statistics. We collect this information automatically through cookies and other tracking technologies.<\\/p><\\/li>\\r\\n        <\\/ul>\\r\\n        <\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">How We Use Information<\\/h5>\\r\\n        <p>The information we collect allows us to:<\\/p>\\r\\n        <ul>\\r\\n            <li>Operate and maintain the Website effectively.<\\/li>\\r\\n            <li>Send you newsletters or marketing communications, but only with your consent.<\\/li>\\r\\n            <li>Respond to your inquiries and fulfill your requests.<\\/li>\\r\\n            <li>Improve the Website and your user experience.<\\/li>\\r\\n        <\\/ul>\\r\\n        <\\/div>\\r\\n\\r\\n       <div class=\\\"mb-5\\\">\\r\\n         <h5 class=\\\"mb-3\\\">Sharing of Information<\\/h5>\\r\\n        <p>We may share your information with trusted third-party service providers who assist us in operating the Website and delivering our services. These providers are obligated by contract to keep your information confidential and use it only for the specific purposes we disclose it for.<\\/p>\\r\\n        <p>We will never share your personal information with any third parties for marketing purposes without your explicit consent.<\\/p>\\r\\n       <\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">Data Retention<\\/h5>\\r\\n        <p>We retain your personal information only for as long as necessary to fulfill the purposes it was collected for. We may retain it for longer periods only if required or permitted by law, to resolve disputes, enforce our agreements, maintain security, or comply with legal, regulatory, and business continuity obligations.<\\/p>\\r\\n        <\\/div>\\r\\n\\r\\n      <div class=\\\"mb-5\\\">\\r\\n          <h5 class=\\\"mb-3\\\">Security Measures<\\/h5>\\r\\n        <p>We take reasonable precautions to protect your information from unauthorized access, disclosure, alteration, or destruction. However, complete security cannot be guaranteed for any website or internet transmission.<\\/p>\\r\\n\\r\\n      <\\/div>\\r\\n\\r\\n      <div>\\r\\n        <h5 class=\\\"mb-3\\\">Changes to this Privacy Policy<\\/h5>\\r\\n        <p>We may update this Privacy Policy periodically. We will notify you of any changes by posting the revised policy on the Website. We recommend reviewing this policy regularly to stay informed of any updates. This is a sample policy and may need adjustments to comply with specific laws and reflect your website\'s unique data practices. Consider consulting with a legal professional to ensure your policy is fully compliant.<\\/p>\\r\\n      <\\/div>                    <\\/div>\"}',NULL,'basic','terms-of-service','2025-10-24 19:17:36','2026-03-16 01:34:36'),(29,'policy_pages.element','{\"title\":\"Privacy Policy\",\"details\":\"<div class=\\\"policy-data\\\">\\r\\n                        <div class=\\\"mb-5\\\">\\r\\n    <h5 class=\\\"mb-3\\\">Introduction<\\/h5>\\r\\n        <p>\\r\\n            This Privacy Policy describes how we collect, use, and disclose information, including personal information, in connection with your use of our website, services, features, mobile applications, communications, and related online tools. It also explains your rights, choices, data protection measures, and how we ensure transparency, security, and compliance with applicable privacy laws and regulations across all our digital platforms.\\r\\n        <\\/p>\\r\\n<\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">Information We Collect<\\/h5>\\r\\n        <p>We collect two main types of information on the Website:<\\/p>\\r\\n        <ul>\\r\\n            <li><p>Personal Information: This includes data that can identify you as an individual, such as your name, email address, phone number, or mailing address. We only collect this information when you voluntarily provide it to us, like signing up for a newsletter, contacting us through a form, or making a purchase.<\\/p><\\/li>\\r\\n            <li><p>Non-Personal Information: This data cannot be used to identify you directly. It includes details like your browser type, device type, operating system, IP address, browsing activity, and usage statistics. We collect this information automatically through cookies and other tracking technologies.<\\/p><\\/li>\\r\\n        <\\/ul>\\r\\n        <\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">How We Use Information<\\/h5>\\r\\n        <p>The information we collect allows us to:<\\/p>\\r\\n        <ul>\\r\\n            <li>Operate and maintain the Website effectively.<\\/li>\\r\\n            <li>Send you newsletters or marketing communications, but only with your consent.<\\/li>\\r\\n            <li>Respond to your inquiries and fulfill your requests.<\\/li>\\r\\n            <li>Improve the Website and your user experience.<\\/li>\\r\\n        <\\/ul>\\r\\n        <\\/div>\\r\\n\\r\\n       <div class=\\\"mb-5\\\">\\r\\n         <h5 class=\\\"mb-3\\\">Sharing of Information<\\/h5>\\r\\n        <p>We may share your information with trusted third-party service providers who assist us in operating the Website and delivering our services. These providers are obligated by contract to keep your information confidential and use it only for the specific purposes we disclose it for.<\\/p>\\r\\n        <p>We will never share your personal information with any third parties for marketing purposes without your explicit consent.<\\/p>\\r\\n       <\\/div>\\r\\n\\r\\n        <div class=\\\"mb-5\\\">\\r\\n            <h5 class=\\\"mb-3\\\">Data Retention<\\/h5>\\r\\n        <p>We retain your personal information only for as long as necessary to fulfill the purposes it was collected for. We may retain it for longer periods only if required or permitted by law, to resolve disputes, enforce our agreements, maintain security, or comply with legal, regulatory, and business continuity obligations.<\\/p>\\r\\n        <\\/div>\\r\\n\\r\\n      <div class=\\\"mb-5\\\">\\r\\n          <h5 class=\\\"mb-3\\\">Security Measures<\\/h5>\\r\\n        <p>We take reasonable precautions to protect your information from unauthorized access, disclosure, alteration, or destruction. However, complete security cannot be guaranteed for any website or internet transmission.<\\/p>\\r\\n\\r\\n      <\\/div>\\r\\n\\r\\n      <div>\\r\\n        <h5 class=\\\"mb-3\\\">Changes to this Privacy Policy<\\/h5>\\r\\n        <p>We may update this Privacy Policy periodically. We will notify you of any changes by posting the revised policy on the Website. We recommend reviewing this policy regularly to stay informed of any updates. This is a sample policy and may need adjustments to comply with specific laws and reflect your website\'s unique data practices. Consider consulting with a legal professional to ensure your policy is fully compliant.<\\/p>\\r\\n      <\\/div>                    <\\/div>\"}',NULL,'basic','privacy-policy','2025-10-24 19:17:57','2026-03-16 01:35:10'),(31,'blog.content','{\"tag\":\"Stay Updated\",\"title\":\"Latest News\",\"button\":\"View All Blogs\",\"button_url\":\"blogs\"}',NULL,'basic','','2025-10-24 19:21:39','2026-05-11 05:23:43'),(60,'banner.element','{\"has_image\":[\"1\"],\"tag\":\"Style Meets Performance\",\"heading\":\"AUTO CAR MODE ACCESSORIES HEAR\",\"highlight_position\":\"1,2\",\"short_description\":\"It is a long established fact that a reader will be distracted by the content of a page when looking at its layout.\",\"button_text\":\"Shop Now\",\"click_url\":\"products\",\"image\":\"69fc98cf352051778161871.png\"}',NULL,'basic','','2025-11-01 22:24:40','2026-05-07 07:51:11'),(61,'banner.element','{\"has_image\":[\"1\"],\"tag\":\"Upgrade Your Ride\",\"heading\":\"TREND NEW CAR PARTS HERE\",\"highlight_position\":\"1,2\",\"short_description\":\"It is a long established fact that a reader will be distracted by the content of a page when looking at its layout.\",\"button_text\":\"Shop Now\",\"click_url\":\"products\",\"image\":\"69fc98c61ed2d1778161862.png\"}',NULL,'basic','','2025-11-01 22:25:17','2026-05-07 07:51:02'),(72,'popular_categories.content','{\"tag\":\"Browse Best\",\"title\":\"Popular Categories\",\"button\":\"VIew All Categories\",\"button_url\":\"all-category\"}',NULL,'basic','','2025-11-02 00:22:34','2026-05-07 08:06:22'),(85,'blog.element','{\"has_image\":[\"1\"],\"title\":\"Signs Your Car Needs New Air Filters and Why It Matters\",\"description\":\"<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Reactive Model of Service Centers: Addressing Issues After They\\r\\n        Arise<\\/h6>\\r\\n    <div>The landscape of service center automation has undergone a remarkable\\r\\n        transformation over the past few decades, shifting from reactive to proactive\\r\\n        approaches. Initially, service centers operated on a reactive model, primarily\\r\\n        addressing issues only after they arose. This method often involved responding\\r\\n        to customer complaints and troubleshooting problems as they emerged, leading to\\r\\n        higher levels of downtime and customer dissatisfaction. The focus was largely on\\r\\n        fixing problems rather than preventing them, which created a cycle of continuous\\r\\n        reaction to service issues.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<blockquote class=\\\"mb-5\\\" style=\\\"background-color:#ffeedd;font-style:italic;text-align:center;padding:20px;font-size:18px;border-left:4px solid #ffc387;\\\">\\r\\n    Aenean metus lectus at id. Morbi aliquet commodo a sodales eget. Eu justo ante nibh\\r\\n    et a turpis, aliquam phasellus hymenaeos, imperdiet eget cras sociosqu, tincidunt a\\r\\n    amet. Faucibus urna luctus, arcu ni<\\/blockquote>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Shifting Paradigms: The Move Toward Proactive Service Models<\\/h6>\\r\\n    <div>As technology advanced, the paradigm began to shift towards a more proactive\\r\\n        approach. The rise of advanced data analytics and machine learning techniques\\r\\n        enabled service centers to anticipate potential issues before they occurred. By\\r\\n        analyzing historical data and recognizing patterns, service centers could now\\r\\n        predict when equipment might fail or when a system could encounter problems.\\r\\n        This shift not only reduced the frequency of unexpected disruptions but also\\r\\n        improved overall operational efficiency. Predictive maintenance became a key\\r\\n        feature of proactive service centers, allowing them to schedule maintenance\\r\\n        activities during non-peak hours and address issues before they impacted the\\r\\n        customer experience.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Harnessing Data Analytics and Machine Learning for Predictive\\r\\n        Maintenance<\\/h6>\\r\\n    <div>This evolution was further accelerated by the integration of artificial\\r\\n        intelligence (AI) and automation tools. AI-driven systems can now monitor and\\r\\n        analyze real-time data from various sources, providing insights into potential\\r\\n        issues and suggesting preventive measures. Automation tools facilitate swift\\r\\n        responses to identified issues, often without the need for human intervention.\\r\\n        For instance, automated systems can initiate repairs or adjustments based on\\r\\n        predefined parameters, ensuring that minor issues are resolved before they\\r\\n        escalate into significant problems.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Role of AI and Automation in Revolutionizing Service Center\\r\\n        Operations<\\/h6>\\r\\n    <div>The proactive approach not only enhances operational efficiency but also\\r\\n        fosters a more positive customer experience. By addressing potential issues\\r\\n        before they impact customers, service centers can ensure a higher level of\\r\\n        service continuity and reliability. Customers benefit from fewer disruptions and\\r\\n        a more streamlined experience, leading to increased satisfaction and loyalty.\\r\\n    <\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div>\\r\\n    <h6 class=\\\"mb-2\\\">Enhancing Customer Experience Through Proactive Service Strategies\\r\\n    <\\/h6>\\r\\n    <div>In essence, the evolution from a reactive to a proactive model in service\\r\\n        center automation represents a significant leap forward. It highlights the\\r\\n        importance of leveraging advanced technologies to not only address problems but\\r\\n        to anticipate and prevent them, ultimately leading to a more efficient and\\r\\n        customer-centric operation. As technology continues to evolve, service centers\\r\\n        will likely see even more sophisticated solutions that further enhance their\\r\\n        ability to provide seamless and proactive service.<\\/div>\\r\\n<\\/div>\",\"image\":\"69c92f656cb921774792549.png\"}',NULL,'basic','signs-your-car-needs-new-air-filters-and-why-it-matters','2025-11-03 16:54:20','2026-05-12 09:17:13'),(86,'blog.element','{\"has_image\":[\"1\"],\"title\":\"Upgrade Your Ride: Best Performance Parts for Cars\",\"description\":\"<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Reactive Model of Service Centers: Addressing Issues After They\\r\\n        Arise<\\/h6>\\r\\n    <div>The landscape of service center automation has undergone a remarkable\\r\\n        transformation over the past few decades, shifting from reactive to proactive\\r\\n        approaches. Initially, service centers operated on a reactive model, primarily\\r\\n        addressing issues only after they arose. This method often involved responding\\r\\n        to customer complaints and troubleshooting problems as they emerged, leading to\\r\\n        higher levels of downtime and customer dissatisfaction. The focus was largely on\\r\\n        fixing problems rather than preventing them, which created a cycle of continuous\\r\\n        reaction to service issues.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<blockquote class=\\\"mb-5\\\" style=\\\"background-color:#ffeedd;font-style:italic;text-align:center;padding:20px;font-size:18px;border-left:4px solid #ffc387;\\\">\\r\\n    Aenean metus lectus at id. Morbi aliquet commodo a sodales eget. Eu justo ante nibh\\r\\n    et a turpis, aliquam phasellus hymenaeos, imperdiet eget cras sociosqu, tincidunt a\\r\\n    amet. Faucibus urna luctus, arcu ni<\\/blockquote>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Shifting Paradigms: The Move Toward Proactive Service Models<\\/h6>\\r\\n    <div>As technology advanced, the paradigm began to shift towards a more proactive\\r\\n        approach. The rise of advanced data analytics and machine learning techniques\\r\\n        enabled service centers to anticipate potential issues before they occurred. By\\r\\n        analyzing historical data and recognizing patterns, service centers could now\\r\\n        predict when equipment might fail or when a system could encounter problems.\\r\\n        This shift not only reduced the frequency of unexpected disruptions but also\\r\\n        improved overall operational efficiency. Predictive maintenance became a key\\r\\n        feature of proactive service centers, allowing them to schedule maintenance\\r\\n        activities during non-peak hours and address issues before they impacted the\\r\\n        customer experience.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Harnessing Data Analytics and Machine Learning for Predictive\\r\\n        Maintenance<\\/h6>\\r\\n    <div>This evolution was further accelerated by the integration of artificial\\r\\n        intelligence (AI) and automation tools. AI-driven systems can now monitor and\\r\\n        analyze real-time data from various sources, providing insights into potential\\r\\n        issues and suggesting preventive measures. Automation tools facilitate swift\\r\\n        responses to identified issues, often without the need for human intervention.\\r\\n        For instance, automated systems can initiate repairs or adjustments based on\\r\\n        predefined parameters, ensuring that minor issues are resolved before they\\r\\n        escalate into significant problems.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Role of AI and Automation in Revolutionizing Service Center\\r\\n        Operations<\\/h6>\\r\\n    <div>The proactive approach not only enhances operational efficiency but also\\r\\n        fosters a more positive customer experience. By addressing potential issues\\r\\n        before they impact customers, service centers can ensure a higher level of\\r\\n        service continuity and reliability. Customers benefit from fewer disruptions and\\r\\n        a more streamlined experience, leading to increased satisfaction and loyalty.\\r\\n    <\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div>\\r\\n    <h6 class=\\\"mb-2\\\">Enhancing Customer Experience Through Proactive Service Strategies\\r\\n    <\\/h6>\\r\\n    <div>In essence, the evolution from a reactive to a proactive model in service\\r\\n        center automation represents a significant leap forward. It highlights the\\r\\n        importance of leveraging advanced technologies to not only address problems but\\r\\n        to anticipate and prevent them, ultimately leading to a more efficient and\\r\\n        customer-centric operation. As technology continues to evolve, service centers\\r\\n        will likely see even more sophisticated solutions that further enhance their\\r\\n        ability to provide seamless and proactive service.<\\/div>\\r\\n<\\/div>\",\"image\":\"69c92f54170af1774792532.png\"}',NULL,'basic','upgrade-your-ride-best-performance-parts-for-cars','2025-11-03 16:54:32','2026-05-12 09:17:04'),(87,'blog.element','{\"has_image\":[\"1\"],\"title\":\"Car Battery Buying Guide: What You Need to Know\",\"description\":\"<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Reactive Model of Service Centers: Addressing Issues After They\\r\\n        Arise<\\/h6>\\r\\n    <div>The landscape of service center automation has undergone a remarkable\\r\\n        transformation over the past few decades, shifting from reactive to proactive\\r\\n        approaches. Initially, service centers operated on a reactive model, primarily\\r\\n        addressing issues only after they arose. This method often involved responding\\r\\n        to customer complaints and troubleshooting problems as they emerged, leading to\\r\\n        higher levels of downtime and customer dissatisfaction. The focus was largely on\\r\\n        fixing problems rather than preventing them, which created a cycle of continuous\\r\\n        reaction to service issues.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<blockquote class=\\\"mb-5\\\" style=\\\"background-color:#ffeedd;font-style:italic;text-align:center;padding:20px;font-size:18px;border-left:4px solid #ffc387;\\\">\\r\\n    Aenean metus lectus at id. Morbi aliquet commodo a sodales eget. Eu justo ante nibh\\r\\n    et a turpis, aliquam phasellus hymenaeos, imperdiet eget cras sociosqu, tincidunt a\\r\\n    amet. Faucibus urna luctus, arcu ni<\\/blockquote>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Shifting Paradigms: The Move Toward Proactive Service Models<\\/h6>\\r\\n    <div>As technology advanced, the paradigm began to shift towards a more proactive\\r\\n        approach. The rise of advanced data analytics and machine learning techniques\\r\\n        enabled service centers to anticipate potential issues before they occurred. By\\r\\n        analyzing historical data and recognizing patterns, service centers could now\\r\\n        predict when equipment might fail or when a system could encounter problems.\\r\\n        This shift not only reduced the frequency of unexpected disruptions but also\\r\\n        improved overall operational efficiency. Predictive maintenance became a key\\r\\n        feature of proactive service centers, allowing them to schedule maintenance\\r\\n        activities during non-peak hours and address issues before they impacted the\\r\\n        customer experience.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Harnessing Data Analytics and Machine Learning for Predictive\\r\\n        Maintenance<\\/h6>\\r\\n    <div>This evolution was further accelerated by the integration of artificial\\r\\n        intelligence (AI) and automation tools. AI-driven systems can now monitor and\\r\\n        analyze real-time data from various sources, providing insights into potential\\r\\n        issues and suggesting preventive measures. Automation tools facilitate swift\\r\\n        responses to identified issues, often without the need for human intervention.\\r\\n        For instance, automated systems can initiate repairs or adjustments based on\\r\\n        predefined parameters, ensuring that minor issues are resolved before they\\r\\n        escalate into significant problems.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Role of AI and Automation in Revolutionizing Service Center\\r\\n        Operations<\\/h6>\\r\\n    <div>The proactive approach not only enhances operational efficiency but also\\r\\n        fosters a more positive customer experience. By addressing potential issues\\r\\n        before they impact customers, service centers can ensure a higher level of\\r\\n        service continuity and reliability. Customers benefit from fewer disruptions and\\r\\n        a more streamlined experience, leading to increased satisfaction and loyalty.\\r\\n    <\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div>\\r\\n    <h6 class=\\\"mb-2\\\">Enhancing Customer Experience Through Proactive Service Strategies\\r\\n    <\\/h6>\\r\\n    <div>In essence, the evolution from a reactive to a proactive model in service\\r\\n        center automation represents a significant leap forward. It highlights the\\r\\n        importance of leveraging advanced technologies to not only address problems but\\r\\n        to anticipate and prevent them, ultimately leading to a more efficient and\\r\\n        customer-centric operation. As technology continues to evolve, service centers\\r\\n        will likely see even more sophisticated solutions that further enhance their\\r\\n        ability to provide seamless and proactive service.<\\/div>\\r\\n<\\/div>\",\"image\":\"69c92f44a355e1774792516.png\"}',NULL,'basic','car-battery-buying-guide-what-you-need-to-know','2025-11-03 16:54:44','2026-05-12 09:16:55'),(88,'blog.element','{\"has_image\":[\"1\"],\"title\":\"Common Car Parts That Need Regular Replacement\",\"description\":\"<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Reactive Model of Service Centers: Addressing Issues After They\\r\\n        Arise<\\/h6>\\r\\n    <div>The landscape of service center automation has undergone a remarkable\\r\\n        transformation over the past few decades, shifting from reactive to proactive\\r\\n        approaches. Initially, service centers operated on a reactive model, primarily\\r\\n        addressing issues only after they arose. This method often involved responding\\r\\n        to customer complaints and troubleshooting problems as they emerged, leading to\\r\\n        higher levels of downtime and customer dissatisfaction. The focus was largely on\\r\\n        fixing problems rather than preventing them, which created a cycle of continuous\\r\\n        reaction to service issues.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<blockquote class=\\\"mb-5\\\" style=\\\"background-color:#ffeedd;font-style:italic;text-align:center;padding:20px;font-size:18px;border-left:4px solid #ffc387;\\\">\\r\\n    Aenean metus lectus at id. Morbi aliquet commodo a sodales eget. Eu justo ante nibh\\r\\n    et a turpis, aliquam phasellus hymenaeos, imperdiet eget cras sociosqu, tincidunt a\\r\\n    amet. Faucibus urna luctus, arcu ni<\\/blockquote>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Shifting Paradigms: The Move Toward Proactive Service Models<\\/h6>\\r\\n    <div>As technology advanced, the paradigm began to shift towards a more proactive\\r\\n        approach. The rise of advanced data analytics and machine learning techniques\\r\\n        enabled service centers to anticipate potential issues before they occurred. By\\r\\n        analyzing historical data and recognizing patterns, service centers could now\\r\\n        predict when equipment might fail or when a system could encounter problems.\\r\\n        This shift not only reduced the frequency of unexpected disruptions but also\\r\\n        improved overall operational efficiency. Predictive maintenance became a key\\r\\n        feature of proactive service centers, allowing them to schedule maintenance\\r\\n        activities during non-peak hours and address issues before they impacted the\\r\\n        customer experience.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Harnessing Data Analytics and Machine Learning for Predictive\\r\\n        Maintenance<\\/h6>\\r\\n    <div>This evolution was further accelerated by the integration of artificial\\r\\n        intelligence (AI) and automation tools. AI-driven systems can now monitor and\\r\\n        analyze real-time data from various sources, providing insights into potential\\r\\n        issues and suggesting preventive measures. Automation tools facilitate swift\\r\\n        responses to identified issues, often without the need for human intervention.\\r\\n        For instance, automated systems can initiate repairs or adjustments based on\\r\\n        predefined parameters, ensuring that minor issues are resolved before they\\r\\n        escalate into significant problems.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Role of AI and Automation in Revolutionizing Service Center\\r\\n        Operations<\\/h6>\\r\\n    <div>The proactive approach not only enhances operational efficiency but also\\r\\n        fosters a more positive customer experience. By addressing potential issues\\r\\n        before they impact customers, service centers can ensure a higher level of\\r\\n        service continuity and reliability. Customers benefit from fewer disruptions and\\r\\n        a more streamlined experience, leading to increased satisfaction and loyalty.\\r\\n    <\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div>\\r\\n    <h6 class=\\\"mb-2\\\">Enhancing Customer Experience Through Proactive Service Strategies\\r\\n    <\\/h6>\\r\\n    <div>In essence, the evolution from a reactive to a proactive model in service\\r\\n        center automation represents a significant leap forward. It highlights the\\r\\n        importance of leveraging advanced technologies to not only address problems but\\r\\n        to anticipate and prevent them, ultimately leading to a more efficient and\\r\\n        customer-centric operation. As technology continues to evolve, service centers\\r\\n        will likely see even more sophisticated solutions that further enhance their\\r\\n        ability to provide seamless and proactive service.<\\/div>\\r\\n<\\/div>\",\"image\":\"69c92f37327bd1774792503.png\"}',NULL,'basic','common-car-parts-that-need-regular-replacement','2025-11-03 16:54:55','2026-05-12 09:16:45'),(106,'popular_product.content','{\"has_image\":\"1\",\"tag\":\"Car Wheel\",\"title\":\"Top Selling Product\",\"heading\":\"Buy the Grills\",\"button_text\":\"View All\",\"click_url\":\"products\",\"image\":\"69b78cd799f6b1773636823.png\"}',NULL,'basic','','2026-03-12 10:09:47','2026-03-15 22:53:43'),(109,'brand.content','{\"tag\":\"Top Brands\",\"title\":\"Shop by Brands\",\"page_tag\":\"All brands\",\"page_title\":\"Explore Brands\",\"button\":\"View All Brands\",\"button_url\":\"products\\/brands\"}',NULL,'basic','','2026-03-13 00:43:03','2026-04-28 00:34:39'),(110,'app.content','{\"has_image\":\"1\",\"title\":\"Download Mobile App for your device\",\"subtitle\":\"Make sure to download apps only from official app stores to ensure the security of your device.\",\"background_image\":\"69c7773b914471774679867.jpg\",\"side_image\":\"69b3b5d93b39d1773385177.png\"}',NULL,'basic','','2026-03-13 00:59:37','2026-03-28 00:37:47'),(111,'app.element','{\"icon\":\"<i class=\\\"fab fa-google-play\\\"><\\/i>\",\"title\":\"Download on\",\"subtitle\":\"Google Play\",\"click_url\":\"#\"}',NULL,'basic','','2026-03-13 01:00:13','2026-03-13 01:01:17'),(112,'app.element','{\"icon\":\"<i class=\\\"fab fa-apple\\\"><\\/i>\",\"title\":\"Download On\",\"subtitle\":\"App Store\",\"click_url\":\"#\"}',NULL,'basic','','2026-03-13 01:00:39','2026-03-13 01:00:39'),(113,'latest_product.content','{\"tag\":\"New Arrivals\",\"title\":\"Latest Products\",\"button\":\"View All Products\",\"button_url\":\"products\"}',NULL,'basic','','2026-03-13 01:09:28','2026-04-28 01:02:04'),(114,'testimonial.content','{\"title\":\"Review\",\"subtitle\":\"Love From Clients\",\"review_text\":\"Review by 356 users worldwide\",\"rating_number\":\"4.8\",\"rating\":\"5\"}',NULL,'basic','','2026-03-13 01:16:16','2026-05-10 06:00:56'),(115,'testimonial.element','{\"has_image\":\"1\",\"name\":\"Daniel Carter\",\"designation\":\"Automotive Enthusiast\",\"review\":\"I was able to find every accessory my car needed in one place. From engine oil to cleaning tools, the selection is impressive and the ordering process is smooth and reliable.\",\"rating\":\"2\",\"image\":\"69b3ba513024b1773386321.png\"}',NULL,'basic','','2026-03-13 01:18:41','2026-03-13 01:18:41'),(116,'testimonial.element','{\"has_image\":\"1\",\"name\":\"Michael Rodriguez\",\"designation\":\"Professional Mechanic\",\"review\":\"This platform makes it easy to find quality parts for both cars and motorcycles. The product range is wide and it helps me quickly source the items I need for my workshop.\",\"rating\":\"4\",\"image\":\"69b3ba6481fc31773386340.png\"}',NULL,'basic','','2026-03-13 01:19:00','2026-03-13 01:19:00'),(117,'testimonial.element','{\"has_image\":\"1\",\"name\":\"Sarah Mitchell\",\"designation\":\"Car Owner\",\"review\":\"I really like how simple it is to browse through different automotive products. Finding tires, batteries, and maintenance tools for my vehicle has never been this convenient.\",\"rating\":\"5\",\"image\":\"69b3ba7890a9d1773386360.png\"}',NULL,'basic','','2026-03-13 01:19:20','2026-03-13 01:19:20'),(118,'testimonial.element','{\"has_image\":\"1\",\"name\":\"Kevin Thompson\",\"designation\":\"Bike Rider\",\"review\":\"As a motorcycle rider, I often need gear and maintenance items. This marketplace offers everything from riding gloves to bike care kits, all in one organized place.\",\"rating\":\"2\",\"image\":\"69b3ba8cbd5171773386380.png\"}',NULL,'basic','','2026-03-13 01:19:40','2026-03-13 01:19:40'),(119,'testimonial.element','{\"has_image\":\"1\",\"name\":\"Emily Watson\",\"designation\":\"Auto Accessories Buyer\",\"review\":\"\\u201cThe variety of car accessories available here is excellent. I found interior items, detailing products, and maintenance supplies without needing to search multiple websites.\\u201c\",\"rating\":\"5\",\"image\":\"69b3baa76c3181773386407.png\"}',NULL,'basic','','2026-03-13 01:20:07','2026-04-27 00:25:55'),(120,'testimonial.element','{\"has_image\":\"1\",\"name\":\"Ryan Cooper\",\"designation\":\"Motorcycle Technician\",\"review\":\"\\u201cFor someone who enjoys upgrading cars, this marketplace is perfect. It provides many performance and styling products that are easy to find and simple to order.\\u201d\",\"rating\":\"4\",\"image\":\"69b3baba61d601773386426.png\"}',NULL,'basic','','2026-03-13 01:20:26','2026-04-27 00:25:00'),(121,'cta.content','{\"has_image\":\"1\",\"tag\":\"Save Big\",\"title\":\"Grab Your Super Discount First Purchase\",\"description\":\"Enjoy exclusive savings when you shop with us for the first time. Don\'t miss out on this limited-time offer!\",\"first_button_text\":\"View Shop\",\"first_button_url\":\"products\",\"second_button_text\":\"Get Started\",\"second_button_url\":\"user\\/register\",\"image\":\"69b3bd778454b1773387127.png\"}',NULL,'basic','','2026-03-13 01:32:07','2026-04-28 04:26:34'),(124,'blog.element','{\"has_image\":[\"1\"],\"title\":\"Engine Oil Guide: Which Type Is Best for Your Car?\",\"description\":\"<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Reactive Model of Service Centers: Addressing Issues After They\\r\\n        Arise<\\/h6>\\r\\n    <div>The landscape of service center automation has undergone a remarkable\\r\\n        transformation over the past few decades, shifting from reactive to proactive\\r\\n        approaches. Initially, service centers operated on a reactive model, primarily\\r\\n        addressing issues only after they arose. This method often involved responding\\r\\n        to customer complaints and troubleshooting problems as they emerged, leading to\\r\\n        higher levels of downtime and customer dissatisfaction. The focus was largely on\\r\\n        fixing problems rather than preventing them, which created a cycle of continuous\\r\\n        reaction to service issues.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<blockquote class=\\\"mb-5\\\" style=\\\"background-color:#ffeedd;font-style:italic;text-align:center;padding:20px;font-size:18px;border-left:4px solid #ffc387;\\\">\\r\\n    Aenean metus lectus at id. Morbi aliquet commodo a sodales eget. Eu justo ante nibh\\r\\n    et a turpis, aliquam phasellus hymenaeos, imperdiet eget cras sociosqu, tincidunt a\\r\\n    amet. Faucibus urna luctus, arcu ni<\\/blockquote>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Shifting Paradigms: The Move Toward Proactive Service Models<\\/h6>\\r\\n    <div>As technology advanced, the paradigm began to shift towards a more proactive\\r\\n        approach. The rise of advanced data analytics and machine learning techniques\\r\\n        enabled service centers to anticipate potential issues before they occurred. By\\r\\n        analyzing historical data and recognizing patterns, service centers could now\\r\\n        predict when equipment might fail or when a system could encounter problems.\\r\\n        This shift not only reduced the frequency of unexpected disruptions but also\\r\\n        improved overall operational efficiency. Predictive maintenance became a key\\r\\n        feature of proactive service centers, allowing them to schedule maintenance\\r\\n        activities during non-peak hours and address issues before they impacted the\\r\\n        customer experience.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Harnessing Data Analytics and Machine Learning for Predictive\\r\\n        Maintenance<\\/h6>\\r\\n    <div>This evolution was further accelerated by the integration of artificial\\r\\n        intelligence (AI) and automation tools. AI-driven systems can now monitor and\\r\\n        analyze real-time data from various sources, providing insights into potential\\r\\n        issues and suggesting preventive measures. Automation tools facilitate swift\\r\\n        responses to identified issues, often without the need for human intervention.\\r\\n        For instance, automated systems can initiate repairs or adjustments based on\\r\\n        predefined parameters, ensuring that minor issues are resolved before they\\r\\n        escalate into significant problems.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Role of AI and Automation in Revolutionizing Service Center\\r\\n        Operations<\\/h6>\\r\\n    <div>The proactive approach not only enhances operational efficiency but also\\r\\n        fosters a more positive customer experience. By addressing potential issues\\r\\n        before they impact customers, service centers can ensure a higher level of\\r\\n        service continuity and reliability. Customers benefit from fewer disruptions and\\r\\n        a more streamlined experience, leading to increased satisfaction and loyalty.\\r\\n    <\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div>\\r\\n    <h6 class=\\\"mb-2\\\">Enhancing Customer Experience Through Proactive Service Strategies\\r\\n    <\\/h6>\\r\\n    <div>In essence, the evolution from a reactive to a proactive model in service\\r\\n        center automation represents a significant leap forward. It highlights the\\r\\n        importance of leveraging advanced technologies to not only address problems but\\r\\n        to anticipate and prevent them, ultimately leading to a more efficient and\\r\\n        customer-centric operation. As technology continues to evolve, service centers\\r\\n        will likely see even more sophisticated solutions that further enhance their\\r\\n        ability to provide seamless and proactive service.<\\/div>\\r\\n<\\/div>\",\"image\":\"69c92f2b3dbaa1774792491.png\"}',NULL,'basic','engine-oil-guide-which-type-is-best-for-your-car','2026-03-13 02:26:55','2026-05-12 09:16:37'),(125,'blog.element','{\"has_image\":[\"1\"],\"title\":\"How to Choose the Right Brake Parts for Better Safety\",\"description\":\"<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Reactive Model of Service Centers: Addressing Issues After They\\r\\n        Arise<\\/h6>\\r\\n    <div>The landscape of service center automation has undergone a remarkable\\r\\n        transformation over the past few decades, shifting from reactive to proactive\\r\\n        approaches. Initially, service centers operated on a reactive model, primarily\\r\\n        addressing issues only after they arose. This method often involved responding\\r\\n        to customer complaints and troubleshooting problems as they emerged, leading to\\r\\n        higher levels of downtime and customer dissatisfaction. The focus was largely on\\r\\n        fixing problems rather than preventing them, which created a cycle of continuous\\r\\n        reaction to service issues.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<blockquote class=\\\"mb-5\\\" style=\\\"background-color:#ffeedd;font-style:italic;text-align:center;padding:20px;font-size:18px;border-left:4px solid #ffc387;\\\">\\r\\n    Aenean metus lectus at id. Morbi aliquet commodo a sodales eget. Eu justo ante nibh\\r\\n    et a turpis, aliquam phasellus hymenaeos, imperdiet eget cras sociosqu, tincidunt a\\r\\n    amet. Faucibus urna luctus, arcu ni<\\/blockquote>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Shifting Paradigms: The Move Toward Proactive Service Models<\\/h6>\\r\\n    <div>As technology advanced, the paradigm began to shift towards a more proactive\\r\\n        approach. The rise of advanced data analytics and machine learning techniques\\r\\n        enabled service centers to anticipate potential issues before they occurred. By\\r\\n        analyzing historical data and recognizing patterns, service centers could now\\r\\n        predict when equipment might fail or when a system could encounter problems.\\r\\n        This shift not only reduced the frequency of unexpected disruptions but also\\r\\n        improved overall operational efficiency. Predictive maintenance became a key\\r\\n        feature of proactive service centers, allowing them to schedule maintenance\\r\\n        activities during non-peak hours and address issues before they impacted the\\r\\n        customer experience.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">Harnessing Data Analytics and Machine Learning for Predictive\\r\\n        Maintenance<\\/h6>\\r\\n    <div>This evolution was further accelerated by the integration of artificial\\r\\n        intelligence (AI) and automation tools. AI-driven systems can now monitor and\\r\\n        analyze real-time data from various sources, providing insights into potential\\r\\n        issues and suggesting preventive measures. Automation tools facilitate swift\\r\\n        responses to identified issues, often without the need for human intervention.\\r\\n        For instance, automated systems can initiate repairs or adjustments based on\\r\\n        predefined parameters, ensuring that minor issues are resolved before they\\r\\n        escalate into significant problems.<\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div class=\\\"mb-5\\\">\\r\\n    <h6 class=\\\"mb-2\\\">The Role of AI and Automation in Revolutionizing Service Center\\r\\n        Operations<\\/h6>\\r\\n    <div>The proactive approach not only enhances operational efficiency but also\\r\\n        fosters a more positive customer experience. By addressing potential issues\\r\\n        before they impact customers, service centers can ensure a higher level of\\r\\n        service continuity and reliability. Customers benefit from fewer disruptions and\\r\\n        a more streamlined experience, leading to increased satisfaction and loyalty.\\r\\n    <\\/div>\\r\\n<\\/div>\\r\\n\\r\\n<div>\\r\\n    <h6 class=\\\"mb-2\\\">Enhancing Customer Experience Through Proactive Service Strategies\\r\\n    <\\/h6>\\r\\n    <div>In essence, the evolution from a reactive to a proactive model in service\\r\\n        center automation represents a significant leap forward. It highlights the\\r\\n        importance of leveraging advanced technologies to not only address problems but\\r\\n        to anticipate and prevent them, ultimately leading to a more efficient and\\r\\n        customer-centric operation. As technology continues to evolve, service centers\\r\\n        will likely see even more sophisticated solutions that further enhance their\\r\\n        ability to provide seamless and proactive service.<\\/div>\\r\\n<\\/div>\",\"image\":\"69c92f213d6f91774792481.png\"}',NULL,'basic','how-to-choose-the-right-brake-parts-for-better-safety','2026-03-13 02:27:47','2026-05-12 09:16:25'),(126,'instagram.element','{\"has_image\":[\"1\",\"1\"],\"follow_text\":\"Follow us on Instagram\",\"follow_url\":\"https:\\/\\/www.instagram.com\\/\",\"image\":\"69b3d495156861773393045.jpg\",\"social_image\":\"69b3d80cb680c1773393932.png\"}',NULL,'basic','','2026-03-13 03:10:45','2026-03-13 03:25:32'),(127,'instagram.element','{\"has_image\":[\"1\",\"1\"],\"follow_text\":\"Follow us on Instagram\",\"follow_url\":\"https:\\/\\/www.instagram.com\\/\",\"image\":\"69b3d4a48fa3d1773393060.jpg\",\"social_image\":\"69b3d8058f1c51773393925.png\"}',NULL,'basic','','2026-03-13 03:11:00','2026-03-13 03:25:25'),(128,'instagram.element','{\"has_image\":[\"1\",\"1\"],\"follow_text\":\"Follow us on Instagram\",\"follow_url\":\"https:\\/\\/www.instagram.com\\/\",\"image\":\"69b3d4b00c83d1773393072.jpg\",\"social_image\":\"69b3d7fe824131773393918.png\"}',NULL,'basic','','2026-03-13 03:11:12','2026-03-13 03:25:18'),(129,'instagram.element','{\"has_image\":[\"1\",\"1\"],\"follow_text\":\"Follow us on Instagram\",\"follow_url\":\"https:\\/\\/www.instagram.com\\/\",\"image\":\"69b3d4bc6feba1773393084.jpg\",\"social_image\":\"69b3d7f81cfbe1773393912.png\"}',NULL,'basic','','2026-03-13 03:11:24','2026-03-13 03:25:12'),(130,'instagram.element','{\"has_image\":[\"1\",\"1\"],\"follow_text\":\"Follow us on Instagram\",\"follow_url\":\"https:\\/\\/www.instagram.com\\/\",\"image\":\"69b3d4cb5847a1773393099.jpg\",\"social_image\":\"69b3d7f10bd371773393905.png\"}',NULL,'basic','','2026-03-13 03:11:39','2026-03-13 03:25:05'),(131,'instagram.element','{\"has_image\":[\"1\",\"1\"],\"follow_text\":\"Follow us on Instagram\",\"follow_url\":\"https:\\/\\/www.instagram.com\\/\",\"image\":\"69b3d4d3d6a141773393107.jpg\",\"social_image\":\"69b3d7ead5d611773393898.png\"}',NULL,'basic','','2026-03-13 03:11:47','2026-03-13 03:24:58'),(132,'highlight.element','{\"icon\":\"<i class=\\\"las la-shield-alt\\\"><\\/i>\",\"title\":\"100% Customer Satisfaction\"}',NULL,'basic','','2026-03-13 03:28:47','2026-04-28 06:18:26'),(133,'highlight.element','{\"icon\":\"<i class=\\\"las la-hands-helping\\\"><\\/i>\",\"title\":\"Help and access is our mission\"}',NULL,'basic','','2026-03-13 03:28:57','2026-04-28 06:17:59'),(134,'highlight.element','{\"icon\":\"<i class=\\\"las la-tools\\\"><\\/i>\",\"title\":\"100% quality Car Accessories\"}',NULL,'basic','','2026-03-13 03:29:04','2026-04-28 06:16:47'),(135,'highlight.element','{\"icon\":\"<i class=\\\"las la-headphones\\\"><\\/i>\",\"title\":\"24\\/7 Support for Clients\"}',NULL,'basic','','2026-03-13 03:29:09','2026-04-28 06:16:18'),(136,'login.content','{\"has_image\":\"1\",\"title\":\"Upgrade Every Drive\",\"subtitle\":\"Login in to continue your property search and manage your dashboard.\",\"short_description\":\"Premium Car Parts in Minutes\",\"trusted_text\":\"Trusted by 5,000+ automotive enthusiasts\",\"form_title\":\"Create Your Account\",\"background_image\":\"69b3df639e67b1773395811.png\",\"user_image\":\"69b3e7fc338b71773398012.png\"}',NULL,'basic','','2026-03-13 03:53:39','2026-05-12 22:27:15'),(137,'register.content','{\"has_image\":\"1\",\"title\":\"Upgrade Every Drive\",\"subtitle\":\"Register to continue your property search and manage your dashboard.\",\"short_description\":\"Premium Car Parts in Minutes\",\"trusted_text\":\"Trusted by 5,000+ automotive enthusiasts\",\"form_title\":\"Create Your Account\",\"background_image\":\"69b3e701aae0c1773397761.png\",\"user_image\":\"69b3e7e37a2091773397987.png\"}',NULL,'basic','','2026-03-13 04:29:21','2026-05-12 22:27:58'),(138,'footer.content','{\"subscriber_title\":\"Want to stay up to date?\",\"subscriber_desc\":\"Subscribe for updates, notifications, and exclusive offers. Stay connected!\",\"short_description\":\"Your trusted destination for genuine car parts and accessories. We ensure quality, reliability, and fast delivery to keep your vehicle running at its best.\"}',NULL,'basic','','2026-03-13 08:42:51','2026-05-13 03:23:28'),(139,'about.content','{\"has_image\":\"1\",\"title\":\"Top Picks\",\"subtitle\":\"Our Journey in Auto Excellence\",\"review_text\":\"10M+ Happy Clients\",\"review_number\":\"(4.5)\",\"rating\":\"4\",\"brand_text\":\"Trusted by professionals and businesses\",\"video_url\":\"https:\\/\\/www.youtube.com\\/watch?v=WOb4cj7izpE\",\"description\":\"Garaze Auto Parts, with a rich 12-year legacy, stands as a trusted online destination for\\r\\n                        automotive enthusiasts seeking a wide range of high-quality vehicle components, all of which\\r\\n                        undergo rigorous quality checks to meet or exceed industry standards\\u2014ensuring reliability and\\r\\n                        confidence in every purchase.\",\"image\":\"6a01685f8c31d1778477151.png\",\"avatar_image\":\"6a0168781bbdd1778477176.png\"}',NULL,'basic','','2026-03-13 09:13:05','2026-05-10 23:26:16'),(140,'client.element','{\"has_image\":\"1\",\"image\":\"69c949301f61d1774799152.png\"}',NULL,'basic','','2026-03-13 09:35:40','2026-03-29 09:45:52'),(141,'client.element','{\"has_image\":\"1\",\"image\":\"69c9492a17b3b1774799146.png\"}',NULL,'basic','','2026-03-13 09:35:45','2026-03-29 09:45:46'),(142,'client.element','{\"has_image\":\"1\",\"image\":\"69c9492377fd71774799139.png\"}',NULL,'basic','','2026-03-13 09:35:51','2026-03-29 09:45:39'),(143,'client.element','{\"has_image\":\"1\",\"image\":\"69c9491c3ca031774799132.png\"}',NULL,'basic','','2026-03-13 09:35:56','2026-03-29 09:45:32'),(144,'client.element','{\"has_image\":\"1\",\"image\":\"69c94916387cb1774799126.png\"}',NULL,'basic','','2026-03-13 09:36:06','2026-03-29 09:45:26'),(145,'contact.content','{\"has_image\":\"1\",\"email_title\":\"Email Us\",\"email_desc\":\"Reach out anytime\\u2014our team is ready to assist you.\",\"email_address\":\"support@sparecom.com\",\"number_title\":\"Call Us\",\"number_desc\":\"Give us a call\\u2014we\'re happy to help you anywhere, anytime.\",\"number\":\"+208544-0142\",\"address_title\":\"Find Us\",\"address_desc\":\"Find our location and plan your visit with confidence.\",\"address\":\"Washington DC, USA\",\"title\":\"Feature Domain\",\"heading\":\"Connect With Our Experts\",\"subheading\":\"How quick is quick? We balance speed and quality to deliver top-notch design\\u2014fast.\",\"google_map_link\":\"https:\\/\\/www.google.com\\/maps\\/embed?pb=!1m18!1m12!1m3!1d55945.16225505631!2d-73.90847969206546!3d40.66490264739892!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1601263396347!5m2!1sen!2sbd\",\"thumb_image\":\"6a015e4e40b081778474574.png\",\"mail_image\":\"6a015e4fdf1b81778474575.png\",\"phone_image\":\"6a015e4fdf8fd1778474575.png\",\"address_image\":\"6a015e4fe006d1778474575.png\"}',NULL,'basic','','2026-03-13 09:47:34','2026-05-13 04:47:42'),(146,'contact.element','{\"has_image\":\"1\",\"title\":\"address\",\"image\":\"6a00979369a8b1778423699.png\"}',NULL,'basic','','2026-03-13 09:48:30','2026-05-10 08:34:59'),(147,'contact.element','{\"has_image\":\"1\",\"title\":\"number\",\"image\":\"6a009788e3c0e1778423688.png\"}',NULL,'basic','','2026-03-13 09:48:46','2026-05-10 08:34:48'),(148,'contact.element','{\"has_image\":\"1\",\"title\":\"email\",\"image\":\"6a00973906cb21778423609.png\"}',NULL,'basic','','2026-03-13 09:49:00','2026-05-10 08:34:33'),(149,'footer.element','{\"has_image\":\"1\",\"image\":\"69b4eb1d9106f1773464349.png\"}',NULL,'basic','','2026-03-13 22:59:09','2026-03-13 22:59:11'),(150,'footer.element','{\"has_image\":\"1\",\"image\":\"69b4eb2ee65631773464366.png\"}',NULL,'basic','','2026-03-13 22:59:26','2026-03-13 22:59:26'),(151,'footer.element','{\"has_image\":\"1\",\"image\":\"69b4eb367728f1773464374.png\"}',NULL,'basic','','2026-03-13 22:59:34','2026-03-13 22:59:34'),(152,'footer.element','{\"has_image\":\"1\",\"image\":\"69b4eb3d2e0f61773464381.png\"}',NULL,'basic','','2026-03-13 22:59:41','2026-03-13 22:59:41'),(153,'footer.element','{\"has_image\":\"1\",\"image\":\"69b4eb43a805e1773464387.png\"}',NULL,'basic','','2026-03-13 22:59:47','2026-03-13 22:59:47'),(154,'footer.element','{\"has_image\":\"1\",\"image\":\"69b4eb4aa95751773464394.png\"}',NULL,'basic','','2026-03-13 22:59:54','2026-03-13 22:59:54'),(155,'top_selling_product.content','{\"tag\":\"Top Picks\",\"title\":\"Top Selling Product\",\"button\":\"VIew All Products\",\"button_url\":\"products\"}',NULL,'basic','','2026-03-16 01:10:40','2026-05-11 07:36:21'),(156,'top_deals.content','{\"tag\":\"Deal Drop\",\"title\":\"Latest Deal of the week\",\"button\":\"VIew All Products\",\"button_url\":\"products\"}',NULL,'basic','','2026-03-21 09:27:31','2026-05-11 05:30:24'),(157,'limited_stock.content','{\"tag\":\"Limited Units\",\"title\":\"Limited Stock\",\"button\":\"VIew All Products\",\"button_url\":\"products\"}',NULL,'basic','','2026-03-21 09:37:07','2026-05-11 05:31:11'),(158,'service-highlights.element','{\"has_image\":[\"1\"],\"image\":\"69c934efb71ea1774793967.jpg\"}',NULL,'basic','','2026-03-29 08:19:27','2026-03-29 08:19:27'),(159,'service-highlights.element','{\"has_image\":[\"1\"],\"image\":\"69c934faa874f1774793978.jpg\"}',NULL,'basic','','2026-03-29 08:19:38','2026-03-29 08:19:38'),(160,'service-highlights.element','{\"has_image\":[\"1\"],\"image\":\"69c93502942d71774793986.jpg\"}',NULL,'basic','','2026-03-29 08:19:46','2026-03-29 08:19:46'),(161,'service-highlights.element','{\"has_image\":[\"1\"],\"image\":\"69c9350bb52901774793995.jpg\"}',NULL,'basic','','2026-03-29 08:19:55','2026-03-29 08:19:55'),(162,'service-highlights.element','{\"has_image\":[\"1\"],\"image\":\"69c935179579b1774794007.jpg\"}',NULL,'basic','','2026-03-29 08:20:07','2026-03-29 08:20:07'),(163,'service-highlights.element','{\"has_image\":[\"1\"],\"image\":\"69c93520766ba1774794016.jpg\"}',NULL,'basic','','2026-03-29 08:20:16','2026-03-29 08:20:16'),(164,'video_feature.content','{\"has_image\":\"1\",\"video_link\":\"https:\\/\\/www.youtube.com\\/watch?v=WOb4cj7izpE\",\"image\":\"6a00165f2b1041778390623.png\"}',NULL,'basic','','2026-04-29 04:09:36','2026-05-09 23:23:43'),(165,'top_header.content','{\"mail_icon\":\"<i class=\\\"las la-envelope\\\"><\\/i>\",\"mail_address\":\"mail@test.com\",\"phone_icon\":\"<i class=\\\"las la-phone\\\"><\\/i>\",\"phone_number\":\"+123-456-789\"}',NULL,'basic','','2026-05-07 06:05:38','2026-05-07 06:08:04'),(166,'special_offer.content','{\"title\":\"Stay Updated\",\"subtitle\":\"Special Offers\",\"button_name\":\"View all\",\"button_url\":\"product\"}',NULL,'basic','','2026-05-10 00:42:47','2026-05-10 00:43:16'),(167,'page_banner.content','{\"has_image\":\"1\",\"image\":\"6a016458c1c071778476120.jpg\"}',NULL,'basic','','2026-05-10 23:06:33','2026-05-10 23:08:40'),(168,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168e100e471778477281.png\"}',NULL,'basic','','2026-05-10 23:16:28','2026-05-10 23:28:01'),(169,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168d8b3f271778477272.png\"}',NULL,'basic','','2026-05-10 23:16:34','2026-05-10 23:27:52'),(170,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168d0502591778477264.png\"}',NULL,'basic','','2026-05-10 23:16:40','2026-05-10 23:27:44'),(171,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168c8d07691778477256.png\"}',NULL,'basic','','2026-05-10 23:16:45','2026-05-10 23:27:36'),(172,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168becba1a1778477246.png\"}',NULL,'basic','','2026-05-10 23:16:51','2026-05-10 23:27:26'),(173,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168b47346a1778477236.png\"}',NULL,'basic','','2026-05-10 23:16:56','2026-05-10 23:27:16'),(174,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168ad5d2361778477229.png\"}',NULL,'basic','','2026-05-10 23:17:01','2026-05-10 23:27:09'),(175,'about.element','{\"has_image\":\"1\",\"brand_image\":\"6a0168a5bdd3c1778477221.png\"}',NULL,'basic','','2026-05-10 23:17:08','2026-05-10 23:27:01'),(176,'seo.data','{\"keywords\":[\"SpareCom\",\"auto parts ecommerce\",\"vehicle accessories platform\",\"AI auto parts finder\",\"car parts marketplace\",\"automotive ecommerce solution\",\"spare parts online store\",\"vehicle accessories shop\",\"AI driven ecommerce\",\"car accessories platform\",\"automotive parts management\",\"online spare parts business\",\"vehicle parts marketplace\",\"Laravel auto parts platform\",\"ecommerce solution for auto parts\"],\"description\":\"SpareCom is an AI driven auto parts and vehicle accessories ecommerce platform designed for modern automotive businesses. Easily manage, sell, and discover car parts, spare components, and vehicle accessories with advanced search, smart recommendations, inventory management, and seamless online shopping features.\",\"social_title\":\"SpareCom \\u2013 AI Driven Auto Parts And Vehicle Accessories Ecommerce Platform\",\"social_description\":\"Launch a powerful automotive ecommerce business with SpareCom. Sell auto parts, spare components, and vehicle accessories using AI powered search, smart product discovery, inventory management, and a modern shopping experience for customers and businesses.\",\"image\":\"6a0466c4461d41778673348.png\",\"meta_robots\":null}',NULL,NULL,NULL,'2026-05-13 05:52:53','2026-05-13 05:55:48');
/*!40000 ALTER TABLE `frontends` ENABLE KEYS */;
DROP TABLE IF EXISTS `gateway_currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gateway_currencies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `symbol` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `method_code` int DEFAULT NULL,
  `gateway_alias` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `min_amount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `max_amount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `percent_charge` decimal(5,2) NOT NULL DEFAULT '0.00',
  `fixed_charge` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `rate` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `gateway_parameter` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `gateway_currencies` DISABLE KEYS */;
/*!40000 ALTER TABLE `gateway_currencies` ENABLE KEYS */;
DROP TABLE IF EXISTS `gateways`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gateways` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `form_id` int unsigned NOT NULL DEFAULT '0',
  `code` int DEFAULT NULL,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alias` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NULL',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=>enable, 2=>disable',
  `gateway_parameters` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `supported_currencies` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `crypto` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: fiat currency, 1: crypto currency',
  `extra` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `gateways` DISABLE KEYS */;
/*!40000 ALTER TABLE `gateways` ENABLE KEYS */;
DROP TABLE IF EXISTS `general_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `general_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cur_text` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'currency text',
  `cur_sym` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'currency symbol',
  `email_from` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_from_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_template` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sms_template` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_from` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_template` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_color` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_color` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_config` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'email configuration',
  `sms_config` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `firebase_config` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `global_shortcodes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ev` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'email verification, 0 - dont check, 1 - check',
  `en` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'email notification, 0 - dont send, 1 - send',
  `sv` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'mobile verication, 0 - dont check, 1 - check',
  `sn` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'sms notification, 0 - dont send, 1 - send',
  `pn` tinyint(1) NOT NULL DEFAULT '1',
  `force_ssl` tinyint(1) NOT NULL DEFAULT '0',
  `in_app_payment` tinyint(1) NOT NULL DEFAULT '1',
  `has_cod` tinyint(1) NOT NULL DEFAULT '1',
  `maintenance_mode` tinyint(1) NOT NULL DEFAULT '0',
  `secure_password` tinyint(1) NOT NULL DEFAULT '0',
  `agree` tinyint(1) NOT NULL DEFAULT '0',
  `multi_language` tinyint(1) NOT NULL DEFAULT '1',
  `registration` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: Off	, 1: On',
  `active_template` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `socialite_credentials` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_cron` datetime DEFAULT NULL,
  `available_version` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `system_customized` tinyint(1) NOT NULL DEFAULT '0',
  `paginate_number` int NOT NULL DEFAULT '0',
  `currency_format` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1=>Both\r\n2=>Text Only\r\n3=>Symbol Only',
  `config_progress` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `order_number_prefix` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_engine` tinyint(1) NOT NULL DEFAULT '1',
  `gemini_api_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `openai_api_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `openai_api_model` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `general_settings` DISABLE KEYS */;
INSERT INTO `general_settings` VALUES (1,'SpareCom','USD','$','noreply@localhost.test','Local demo','<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\">\r\n  <!--[if !mso]><!-->\r\n  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">\r\n  <!--<![endif]-->\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n  <title></title>\r\n  <style type=\"text/css\">\r\n.ReadMsgBody { width: 100%; background-color: #ffffff; }\r\n.ExternalClass { width: 100%; background-color: #ffffff; }\r\n.ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height: 100%; }\r\nhtml { width: 100%; }\r\nbody { -webkit-text-size-adjust: none; -ms-text-size-adjust: none; margin: 0; padding: 0; }\r\ntable { border-spacing: 0; table-layout: fixed; margin: 0 auto;border-collapse: collapse; }\r\ntable table table { table-layout: auto; }\r\n.yshortcuts a { border-bottom: none !important; }\r\nimg:hover { opacity: 0.9 !important; }\r\na { color: #0087ff; text-decoration: none; }\r\n.textbutton a { font-family: \'open sans\', arial, sans-serif !important;}\r\n.btn-link a { color:#FFFFFF !important;}\r\n\r\n@media only screen and (max-width: 480px) {\r\nbody { width: auto !important; }\r\n*[class=\"table-inner\"] { width: 90% !important; text-align: center !important; }\r\n*[class=\"table-full\"] { width: 100% !important; text-align: center !important; }\r\n/* image */\r\nimg[class=\"img1\"] { width: 100% !important; height: auto !important; }\r\n}\r\n</style>\r\n\r\n\r\n\r\n  <table bgcolor=\"#414a51\" width=\"100%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n    <tbody><tr>\r\n      <td height=\"50\"></td>\r\n    </tr>\r\n    <tr>\r\n      <td align=\"center\" style=\"text-align:center;vertical-align:top;font-size:0;\">\r\n        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\">\r\n          <tbody><tr>\r\n            <td align=\"center\" width=\"600\">\r\n              <!--header-->\r\n              <table class=\"table-inner\" width=\"95%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                <tbody><tr>\r\n                  <td bgcolor=\"#0087ff\" style=\"border-top-left-radius:6px; border-top-right-radius:6px;text-align:center;vertical-align:top;font-size:0;\" align=\"center\">\r\n                    <table width=\"90%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                      <tbody><tr>\r\n                        <td height=\"20\"></td>\r\n                      </tr>\r\n                      <tr>\r\n                        <td align=\"center\" style=\"font-family: \'Open sans\', Arial, sans-serif; color:#FFFFFF; font-size:16px; font-weight: bold;\">This is a System Generated Email</td>\r\n                      </tr>\r\n                      <tr>\r\n                        <td height=\"20\"></td>\r\n                      </tr>\r\n                    </tbody></table>\r\n                  </td>\r\n                </tr>\r\n              </tbody></table>\r\n              <!--end header-->\r\n              <table class=\"table-inner\" width=\"95%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n                <tbody><tr>\r\n                  <td bgcolor=\"#FFFFFF\" align=\"center\" style=\"text-align:center;vertical-align:top;font-size:0;\">\r\n                    <table align=\"center\" width=\"90%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n                      <tbody><tr>\r\n                        <td height=\"35\"></td>\r\n                      </tr>\r\n                      <!--logo-->\r\n                      <tr>\r\n                        <td align=\"center\" style=\"vertical-align:top;font-size:0;\">\r\n                          <a href=\"#\">\r\n                            <img style=\"display:block; line-height:0px; font-size:0px; border:0px;\" src=\"https://script.viserlab.com/apps/cdn/demo-logo.png\" width=\"220\" alt=\"img\">\r\n                          </a>\r\n                        </td>\r\n                      </tr>\r\n                      <!--end logo-->\r\n                      <tr>\r\n                        <td height=\"40\"></td>\r\n                      </tr>\r\n                      <!--headline-->\r\n                      <tr>\r\n                        <td align=\"center\" style=\"font-family: \'Open Sans\', Arial, sans-serif; font-size: 22px;color:#414a51;font-weight: bold;\">Hello {{fullname}} ({{username}})</td>\r\n                      </tr>\r\n                      <!--end headline-->\r\n                      <tr>\r\n                        <td align=\"center\" style=\"text-align:center;vertical-align:top;font-size:0;\">\r\n                          <table width=\"40\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                            <tbody><tr>\r\n                              <td height=\"20\" style=\" border-bottom:3px solid #0087ff;\"></td>\r\n                            </tr>\r\n                          </tbody></table>\r\n                        </td>\r\n                      </tr>\r\n                      <tr>\r\n                        <td height=\"20\"></td>\r\n                      </tr>\r\n                      <!--content-->\r\n                      <tr>\r\n                        <td align=\"left\" style=\"font-family: \'Open sans\', Arial, sans-serif; color:#7f8c8d; font-size:16px; line-height: 28px;\">{{message}}</td>\r\n                      </tr>\r\n                      <!--end content-->\r\n                      <tr>\r\n                        <td height=\"40\"></td>\r\n                      </tr>\r\n              \r\n                    </tbody></table>\r\n                  </td>\r\n                </tr>\r\n                <tr>\r\n                  <td height=\"45\" align=\"center\" bgcolor=\"#f4f4f4\" style=\"border-bottom-left-radius:6px;border-bottom-right-radius:6px;\">\r\n                    <table align=\"center\" width=\"90%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n                      <tbody><tr>\r\n                        <td height=\"10\"></td>\r\n                      </tr>\r\n                      <!--preference-->\r\n                      <tr>\r\n                        <td class=\"preference-link\" align=\"center\" style=\"font-family: \'Open sans\', Arial, sans-serif; color:#95a5a6; font-size:14px;\">\r\n                          © 2025 <a href=\"#\">{{site_name}}</a>&nbsp;. All Rights Reserved. \r\n                        </td>\r\n                      </tr>\r\n                      <!--end preference-->\r\n                      <tr>\r\n                        <td height=\"10\"></td>\r\n                      </tr>\r\n                    </tbody></table>\r\n                  </td>\r\n                </tr>\r\n              </tbody></table>\r\n            </td>\r\n          </tr>\r\n        </tbody></table>\r\n      </td>\r\n    </tr>\r\n    <tr>\r\n      <td height=\"60\"></td>\r\n    </tr>\r\n  </tbody></table>','hi {{fullname}} ({{username}}), {{message}}','','{{site_name}}','hi {{fullname}} ({{username}}), {{message}}','FF6A00','153a79','{}','{}','{}','{\n    \"site_name\":\"Name of your site\",\n    \"site_currency\":\"Currency of your site\",\n    \"currency_symbol\":\"Symbol of currency\"\n}',0,0,0,0,0,0,0,1,0,0,1,1,1,'basic','{}',NULL,'1.0',0,20,3,'[\"general_setting\",\"logo_favicon\",\"brand\",\"shape\",\"category\",\"product\",\"deposit_method\",\"seo\",\"policy_content\"]','ODN',1,'','','gpt-4o-mini',NULL,'2026-05-12 23:10:57');
/*!40000 ALTER TABLE `general_settings` ENABLE KEYS */;
DROP TABLE IF EXISTS `guests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `firstname` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastname` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dial_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guests` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `session_id` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `guests` DISABLE KEYS */;
/*!40000 ALTER TABLE `guests` ENABLE KEYS */;
DROP TABLE IF EXISTS `languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: not default language, 1: default language',
  `image` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `languages` DISABLE KEYS */;
INSERT INTO `languages` VALUES (1,'English','en',1,'6903891c298b11761839388.png','2020-07-06 03:47:55','2025-10-30 09:49:48');
/*!40000 ALTER TABLE `languages` ENABLE KEYS */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
DROP TABLE IF EXISTS `notification_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT '0',
  `sender` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_from` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_to` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notification_type` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_read` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `notification_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `notification_logs` ENABLE KEYS */;
DROP TABLE IF EXISTS `notification_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `act` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sms_body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `push_body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `shortcodes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `email_status` tinyint(1) NOT NULL DEFAULT '1',
  `email_sent_from_name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_sent_from_address` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_status` tinyint(1) NOT NULL DEFAULT '1',
  `sms_sent_from` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_status` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `notification_templates` DISABLE KEYS */;
INSERT INTO `notification_templates` VALUES (1,'BAL_ADD','Balance - Added','Your Account has been Credited','{{site_name}} - Balance Added','<div>We\'re writing to inform you that an amount of {{amount}} {{site_currency}} has been successfully added to your account.</div><div><br></div><div>Here are the details of the transaction:</div><div><br></div><div><b>Transaction Number: </b>{{trx}}</div><div><b>Current Balance:</b> {{post_balance}} {{site_currency}}</div><div><b>Admin Note:</b> {{remark}}</div><div><br></div><div>If you have any questions or require further assistance, please don\'t hesitate to contact us. We\'re here to assist you.</div>','We\'re writing to inform you that an amount of {{amount}} {{site_currency}} has been successfully added to your account.','{{amount}} {{site_currency}} has been successfully added to your account.','{\"trx\":\"Transaction number for the action\",\"amount\":\"Amount inserted by the admin\",\"remark\":\"Remark inserted by the admin\",\"post_balance\":\"Balance of the user after this transaction\"}',1,'{{site_name}} Finance',NULL,0,NULL,1,'2021-11-03 12:00:00','2024-05-25 00:49:44'),(2,'BAL_SUB','Balance - Subtracted','Your Account has been Debited','{{site_name}} - Balance Subtracted','<div>We wish to inform you that an amount of {{amount}} {{site_currency}} has been successfully deducted from your account.</div><div><br></div><div>Below are the details of the transaction:</div><div><br></div><div><b>Transaction Number:</b> {{trx}}</div><div><b>Current Balance: </b>{{post_balance}} {{site_currency}}</div><div><b>Admin Note:</b> {{remark}}</div><div><br></div><div>Should you require any further clarification or assistance, please do not hesitate to reach out to us. We are here to assist you in any way we can.</div><div><br></div><div>Thank you for your continued trust in {{site_name}}.</div>','We wish to inform you that an amount of {{amount}} {{site_currency}} has been successfully deducted from your account.','{{amount}} {{site_currency}} debited from your account.','{\"trx\":\"Transaction number for the action\",\"amount\":\"Amount inserted by the admin\",\"remark\":\"Remark inserted by the admin\",\"post_balance\":\"Balance of the user after this transaction\"}',1,'{{site_name}} Finance',NULL,1,NULL,0,'2021-11-03 12:00:00','2024-05-08 07:17:48'),(3,'DEPOSIT_COMPLETE','Payment - Automated - Successful','Payment Completed Successfully','{{site_name}} - Deposit successful','<div>We\'re delighted to inform you that your payment of {{amount}} {{site_currency}} via {{method_name}} has been completed.</div><div><br></div><div>Below, you\'ll find the details of your payment:</div><div><br></div><div><b>Amount:</b> {{amount}} {{site_currency}}</div><div><b>Charge: </b>{{charge}} {{site_currency}}</div><div><b>Conversion Rate:</b> 1 {{site_currency}} = {{rate}} {{method_currency}}</div><div><b>Received:</b> {{method_amount}} {{method_currency}}</div><div><b>Paid via:</b> {{method_name}}</div><div><b>Transaction Number:</b> {{trx}}</div><div><br></div><div><br></div><div>If you have any questions or need further assistance, feel free to reach out to our support team. We\'re here to assist you in any way we can.</div>','We\'re delighted to inform you that your payment of {{amount}} {{site_currency}} via {{method_name}} has been completed.','Payment Completed Successfully','{\"trx\":\"Transaction number for the deposit\",\"amount\":\"Amount inserted by the user\",\"charge\":\"Gateway charge set by the admin\",\"rate\":\"Conversion rate between base currency and method currency\",\"method_name\":\"Name of the deposit method\",\"method_currency\":\"Currency of the deposit method\",\"method_amount\":\"Amount after conversion between base currency and method currency\"}',1,'{{site_name}} Billing',NULL,1,NULL,1,'2021-11-03 12:00:00','2025-09-07 11:38:24'),(4,'DEPOSIT_APPROVE','Payment - Manual - Approved','Payment Request Approved','{{site_name}} - Deposit Request Approved','<div>We are pleased to inform you that your payjment request of {{amount}} {{site_currency}} via {{method_name}} has been approved.</div><div><br></div><div>Here are the details of your payment:</div><div><br></div><div><b>Amount:</b> {{amount}} {{site_currency}}</div><div><b>Charge: </b>{{charge}} {{site_currency}}</div><div><b>Conversion Rate:</b> 1 {{site_currency}} = {{rate}} {{method_currency}}</div><div><b>Received: </b>{{method_amount}} {{method_currency}}</div><div><b>Paid via: </b>{{method_name}}</div><div><b>Transaction Number: </b>{{trx}}</div><div><br></div><div>Should you have any questions or require further assistance, please feel free to contact our support team. We\'re here to help.</div>','We are pleased to inform you that your payment request of {{amount}} {{site_currency}} via {{method_name}} has been approved.','Payment of {{amount}} {{site_currency}} via {{method_name}} has been approved.','{\"trx\":\"Transaction number for the deposit\",\"amount\":\"Amount inserted by the user\",\"charge\":\"Gateway charge set by the admin\",\"rate\":\"Conversion rate between base currency and method currency\",\"method_name\":\"Name of the deposit method\",\"method_currency\":\"Currency of the deposit method\",\"method_amount\":\"Amount after conversion between base currency and method currency\"}',1,'{{site_name}} Billing',NULL,1,NULL,0,'2021-11-03 12:00:00','2025-09-07 11:38:11'),(5,'DEPOSIT_REJECT','Payment - Manual - Rejected','Payment Request Rejected','{{site_name}} - Deposit Request Rejected','<div>We regret to inform you that your payment request of {{amount}} {{site_currency}} via {{method_name}} has been rejected.</div><div><br></div><div>Here are the details of the rejected payment:</div><div><br></div><div><b>Conversion Rate:</b> 1 {{site_currency}} = {{rate}} {{method_currency}}</div><div><b>Received:</b> {{method_amount}} {{method_currency}}</div><div><b>Paid via:</b> {{method_name}}</div><div><b>Charge:</b> {{charge}}</div><div><b>Transaction Number:</b> {{trx}}</div><div><br></div><div>If you have any questions or need further clarification, please don\'t hesitate to contact us. We\'re here to assist you.</div><div><br></div><div>Rejection Reason:</div><div>{{rejection_message}}</div><div><br></div><div>Thank you for your understanding.</div>','We regret to inform you that your payment request of {{amount}} {{site_currency}} via {{method_name}} has been rejected.','Your payment request of {{amount}} {{site_currency}} via {{method_name}} has been rejected.','{\"trx\":\"Transaction number for the deposit\",\"amount\":\"Amount inserted by the user\",\"charge\":\"Gateway charge set by the admin\",\"rate\":\"Conversion rate between base currency and method currency\",\"method_name\":\"Name of the deposit method\",\"method_currency\":\"Currency of the deposit method\",\"method_amount\":\"Amount after conversion between base currency and method currency\",\"rejection_message\":\"Rejection message by the admin\"}',1,'{{site_name}} Billing',NULL,1,NULL,0,'2021-11-03 12:00:00','2025-09-07 11:37:55'),(6,'DEPOSIT_REQUEST','Payment - Manual - Requested','Payment Request Submitted Successfully',NULL,'<div>We are pleased to confirm that your payment request of {{amount}} {{site_currency}} via {{method_name}} has been submitted successfully.</div><div><br></div><div>Below are the details of your payment:</div><div><br></div><div><b>Amount:</b> {{amount}} {{site_currency}}</div><div><b>Charge:</b> {{charge}} {{site_currency}}</div><div><b>Conversion Rate:</b> 1 {{site_currency}} = {{rate}} {{method_currency}}</div><div><b>Payable:</b> {{method_amount}} {{method_currency}}</div><div><b>Pay via: </b>{{method_name}}</div><div><b>Transaction Number:</b> {{trx}}</div><div><br></div><div>Should you have any questions or require further assistance, please feel free to reach out to our support team. We\'re here to assist you.</div>','We are pleased to confirm that your payment request of {{amount}} {{site_currency}} via {{method_name}} has been submitted successfully.','Your payment request of {{amount}} {{site_currency}} via {{method_name}} submitted successfully.','{\"trx\":\"Transaction number for the deposit\",\"amount\":\"Amount inserted by the user\",\"charge\":\"Gateway charge set by the admin\",\"rate\":\"Conversion rate between base currency and method currency\",\"method_name\":\"Name of the deposit method\",\"method_currency\":\"Currency of the deposit method\",\"method_amount\":\"Amount after conversion between base currency and method currency\"}',1,'{{site_name}} Billing',NULL,1,NULL,0,'2021-11-03 12:00:00','2025-09-07 11:37:42'),(7,'PASS_RESET_CODE','Password - Reset - Code','Password Reset','{{site_name}} Password Reset Code','<div>We\'ve received a request to reset the password for your account on <b>{{time}}</b>. The request originated from\r\n            the following IP address: <b>{{ip}}</b>, using <b>{{browser}}</b> on <b>{{operating_system}}</b>.\r\n    </div><br>\r\n    <div><span>To proceed with the password reset, please use the following account recovery code</span>: <span><b><font size=\"6\">{{code}}</font></b></span></div><br>\r\n    <div><span>If you did not initiate this password reset request, please disregard this message. Your account security\r\n            remains our top priority, and we advise you to take appropriate action if you suspect any unauthorized\r\n            access to your account.</span></div>','To proceed with the password reset, please use the following account recovery code: {{code}}','To proceed with the password reset, please use the following account recovery code: {{code}}','{\"code\":\"Verification code for password reset\",\"ip\":\"IP address of the user\",\"browser\":\"Browser of the user\",\"operating_system\":\"Operating system of the user\",\"time\":\"Time of the request\"}',1,'{{site_name}} Authentication Center',NULL,0,NULL,0,'2021-11-03 12:00:00','2024-05-08 07:24:57'),(8,'PASS_RESET_DONE','Password - Reset - Confirmation','Password Reset Successful',NULL,'<div><div><span>We are writing to inform you that the password reset for your account was successful. This action was completed at {{time}} from the following browser</span>: <span>{{browser}}</span><span>on {{operating_system}}, with the IP address</span>: <span>{{ip}}</span>.</div><br><div><span>Your account security is our utmost priority, and we are committed to ensuring the safety of your information. If you did not initiate this password reset or notice any suspicious activity on your account, please contact our support team immediately for further assistance.</span></div></div>','We are writing to inform you that the password reset for your account was successful.','We are writing to inform you that the password reset for your account was successful.','{\"ip\":\"IP address of the user\",\"browser\":\"Browser of the user\",\"operating_system\":\"Operating system of the user\",\"time\":\"Time of the request\"}',1,'{{site_name}} Authentication Center',NULL,1,NULL,0,'2021-11-03 12:00:00','2024-04-25 03:27:24'),(9,'ADMIN_SUPPORT_REPLY','Support - Reply','Re: {{ticket_subject}} - Ticket #{{ticket_id}}','{{site_name}} - Support Ticket Replied','<div>\r\n    <div><span>Thank you for reaching out to us regarding your support ticket with the subject</span>:\r\n        <span>\"{{ticket_subject}}\"&nbsp;</span><span>and ticket ID</span>: {{ticket_id}}.</div><br>\r\n    <div><span>We have carefully reviewed your inquiry, and we are pleased to provide you with the following\r\n            response</span><span>:</span></div><br>\r\n    <div>{{reply}}</div><br>\r\n    <div><span>If you have any further questions or need additional assistance, please feel free to reply by clicking on\r\n            the following link</span>: <a href=\"{{link}}\" title=\"\" target=\"_blank\">{{link}}</a><span>. This link will take you to\r\n            the ticket thread where you can provide further information or ask for clarification.</span></div><br>\r\n    <div><span>Thank you for your patience and cooperation as we worked to address your concerns.</span></div>\r\n</div>','Thank you for reaching out to us regarding your support ticket with the subject: \"{{ticket_subject}}\" and ticket ID: {{ticket_id}}. We have carefully reviewed your inquiry. To check the response, please go to the following link: {{link}}','Re: {{ticket_subject}} - Ticket #{{ticket_id}}','{\"ticket_id\":\"ID of the support ticket\",\"ticket_subject\":\"Subject  of the support ticket\",\"reply\":\"Reply made by the admin\",\"link\":\"URL to view the support ticket\"}',1,'{{site_name}} Support Team',NULL,1,NULL,0,'2021-11-03 12:00:00','2024-05-08 07:26:06'),(10,'EVER_CODE','Verification - Email','Email Verification Code',NULL,'<div>\r\n    <div><span>Thank you for taking the time to verify your email address with us. Your email verification code\r\n            is</span>: <b><font size=\"6\">{{code}}</font></b></div><br>\r\n    <div><span>Please enter this code in the designated field on our platform to complete the verification\r\n            process.</span></div><br>\r\n    <div><span>If you did not request this verification code, please disregard this email. Your account security is our\r\n            top priority, and we advise you to take appropriate measures if you suspect any unauthorized access.</span>\r\n    </div><br>\r\n    <div><span>If you have any questions or encounter any issues during the verification process, please don\'t hesitate\r\n            to contact our support team for assistance.</span></div><br>\r\n    <div><span>Thank you for choosing us.</span></div>\r\n</div>','---','---','{\"code\":\"Email verification code\"}',1,'{{site_name}} Verification Center',NULL,0,NULL,0,'2021-11-03 12:00:00','2024-04-25 03:27:12'),(11,'SVER_CODE','Verification - SMS','Verify Your Mobile Number',NULL,'---','Your mobile verification code is {{code}}. Please enter this code in the appropriate field to verify your mobile number. If you did not request this code, please ignore this message.','---','{\"code\":\"SMS Verification Code\"}',0,'{{site_name}} Verification Center',NULL,1,NULL,0,'2021-11-03 12:00:00','2024-04-25 03:27:03'),(12,'WITHDRAW_APPROVE','Withdraw - Approved','Withdrawal Confirmation: Your Request Processed Successfully','{{site_name}} - Withdrawal Request Approved','<div>We are writing to inform you that your withdrawal request of {{amount}} {{site_currency}} via {{method_name}} has been processed successfully.</div><div><br></div><div>Below are the details of your withdrawal:</div><div><br></div><div><b>Amount:</b> {{amount}} {{site_currency}}</div><div><b>Charge:</b> {{charge}} {{site_currency}}</div><div><b>Conversion Rate:</b> 1 {{site_currency}} = {{rate}} {{method_currency}}</div><div><b>You will receive:</b> {{method_amount}} {{method_currency}}</div><div><b>Via:</b> {{method_name}}</div><div><b>Transaction Number:</b> {{trx}}</div><div><br></div><hr><div><br></div><div><b>Details of Processed Payment:</b></div><div>{{admin_details}}</div><div><br></div><div>Should you have any questions or require further assistance, feel free to reach out to our support team. We\'re here to help.</div>','We are writing to inform you that your withdrawal request of {{amount}} {{site_currency}} via {{method_name}} has been processed successfully.','Withdrawal Confirmation: Your Request Processed Successfully','{\"trx\":\"Transaction number for the withdraw\",\"amount\":\"Amount requested by the user\",\"charge\":\"Gateway charge set by the admin\",\"rate\":\"Conversion rate between base currency and method currency\",\"method_name\":\"Name of the withdraw method\",\"method_currency\":\"Currency of the withdraw method\",\"method_amount\":\"Amount after conversion between base currency and method currency\",\"admin_details\":\"Details provided by the admin\"}',1,'{{site_name}} Finance',NULL,1,NULL,0,'2021-11-03 12:00:00','2024-05-08 07:26:37'),(13,'WITHDRAW_REJECT','Withdraw - Rejected','Withdrawal Request Rejected','{{site_name}} - Withdrawal Request Rejected','<div>We regret to inform you that your withdrawal request of {{amount}} {{site_currency}} via {{method_name}} has been rejected.</div><div><br></div><div>Here are the details of your withdrawal:</div><div><br></div><div><b>Amount:</b> {{amount}} {{site_currency}}</div><div><b>Charge:</b> {{charge}} {{site_currency}}</div><div><b>Conversion Rate:</b> 1 {{site_currency}} = {{rate}} {{method_currency}}</div><div><b>Expected Amount:</b> {{method_amount}} {{method_currency}}</div><div><b>Via:</b> {{method_name}}</div><div><b>Transaction Number:</b> {{trx}}</div><div><br></div><hr><div><br></div><div><b>Refund Details:</b></div><div>{{amount}} {{site_currency}} has been refunded to your account, and your current balance is {{post_balance}} {{site_currency}}.</div><div><br></div><hr><div><br></div><div><b>Reason for Rejection:</b></div><div>{{admin_details}}</div><div><br></div><div>If you have any questions or concerns regarding this rejection or need further assistance, please do not hesitate to contact our support team. We apologize for any inconvenience this may have caused.</div>','We regret to inform you that your withdrawal request of {{amount}} {{site_currency}} via {{method_name}} has been rejected.','Withdrawal Request Rejected','{\"trx\":\"Transaction number for the withdraw\",\"amount\":\"Amount requested by the user\",\"charge\":\"Gateway charge set by the admin\",\"rate\":\"Conversion rate between base currency and method currency\",\"method_name\":\"Name of the withdraw method\",\"method_currency\":\"Currency of the withdraw method\",\"method_amount\":\"Amount after conversion between base currency and method currency\",\"post_balance\":\"Balance of the user after fter this action\",\"admin_details\":\"Rejection message by the admin\"}',1,'{{site_name}} Finance',NULL,1,NULL,0,'2021-11-03 12:00:00','2024-05-08 07:26:55'),(14,'WITHDRAW_REQUEST','Withdraw - Requested','Withdrawal Request Confirmation','{{site_name}} - Requested for withdrawal','<div>We are pleased to inform you that your withdrawal request of {{amount}} {{site_currency}} via {{method_name}} has been submitted successfully.</div><div><br></div><div>Here are the details of your withdrawal:</div><div><br></div><div><b>Amount:</b> {{amount}} {{site_currency}}</div><div><b>Charge:</b> {{charge}} {{site_currency}}</div><div><b>Conversion Rate:</b> 1 {{site_currency}} = {{rate}} {{method_currency}}</div><div><b>Expected Amount:</b> {{method_amount}} {{method_currency}}</div><div><b>Via:</b> {{method_name}}</div><div><b>Transaction Number:</b> {{trx}}</div><div><br></div><div>Your current balance is {{post_balance}} {{site_currency}}.</div><div><br></div><div>Should you have any questions or require further assistance, feel free to reach out to our support team. We\'re here to help.</div>','We are pleased to inform you that your withdrawal request of {{amount}} {{site_currency}} via {{method_name}} has been submitted successfully.','Withdrawal request submitted successfully','{\"trx\":\"Transaction number for the withdraw\",\"amount\":\"Amount requested by the user\",\"charge\":\"Gateway charge set by the admin\",\"rate\":\"Conversion rate between base currency and method currency\",\"method_name\":\"Name of the withdraw method\",\"method_currency\":\"Currency of the withdraw method\",\"method_amount\":\"Amount after conversion between base currency and method currency\",\"post_balance\":\"Balance of the user after fter this transaction\"}',1,'{{site_name}} Finance',NULL,1,NULL,0,'2021-11-03 12:00:00','2024-05-08 07:27:20'),(15,'DEFAULT','Default Template','{{subject}}','{{subject}}','{{message}}','{{message}}','{{message}}','{\"subject\":\"Subject\",\"message\":\"Message\"}',1,NULL,NULL,1,NULL,1,'2019-09-14 13:14:22','2024-05-16 01:32:53'),(16,'KYC_APPROVE','KYC Approved','KYC Details has been approved','{{site_name}} - KYC Approved','<div><div><span>We are pleased to inform you that your Know Your Customer (KYC) information has been successfully reviewed and approved. This means that you are now eligible to conduct any payout operations within our system.</span></div><br><div><span>Your commitment to completing the KYC process promptly is greatly appreciated, as it helps us ensure the security and integrity of our platform for all users.</span></div><br><div><span>With your KYC verification now complete, you can proceed with confidence to carry out any payout transactions you require. Should you encounter any issues or have any questions along the way, please don\'t hesitate to reach out to our support team. We\'re here to assist you every step of the way.</span></div><br><div><span>Thank you once again for choosing {{site_name}} and for your cooperation in this matter.</span></div></div>','We are pleased to inform you that your Know Your Customer (KYC) information has been successfully reviewed and approved. This means that you are now eligible to conduct any payout operations within our system.','Your  Know Your Customer (KYC) information has been approved successfully','[]',1,'{{site_name}} Verification Center',NULL,1,NULL,0,NULL,'2024-05-08 07:23:57'),(17,'KYC_REJECT','KYC Rejected','KYC has been rejected','{{site_name}} - KYC Rejected','<div><div><span>We regret to inform you that the Know Your Customer (KYC) information provided has been reviewed and unfortunately, it has not met our verification standards. As a result, we are unable to approve your KYC submission at this time.</span></div><br><div><span>We understand that this news may be disappointing, and we want to assure you that we take these matters seriously to maintain the security and integrity of our platform.</span></div><br><div><span>Reasons for rejection may include discrepancies or incomplete information in the documentation provided. If you believe there has been a misunderstanding or if you would like further clarification on why your KYC was rejected, please don\'t hesitate to contact our support team.</span></div><br><div><span>We encourage you to review your submitted information and ensure that all details are accurate and up-to-date. Once any necessary adjustments have been made, you are welcome to resubmit your KYC information for review.</span></div><br><div><span>We apologize for any inconvenience this may cause and appreciate your understanding and cooperation in this matter.</span></div><br><div>Rejection Reason:</div><div>{{reason}}</div><div><br></div><div><span>Thank you for your continued support and patience.</span></div></div>','We regret to inform you that the Know Your Customer (KYC) information provided has been reviewed and unfortunately, it has not met our verification standards. As a result, we are unable to approve your KYC submission at this time. We encourage you to review your submitted information and ensure that all details are accurate and up-to-date. Once any necessary adjustments have been made, you are welcome to resubmit your KYC information for review.','Your  Know Your Customer (KYC) information has been rejected','{\"reason\":\"Rejection Reason\"}',1,'{{site_name}} Verification Center',NULL,1,NULL,0,NULL,'2024-05-08 07:24:13'),(18,'ORDER_ON_PROCESSING_CONFIRMATION','Send Order On Processing Alert','Order On Processing Alert',NULL,'Greetings from {{site_name}} Your Order is on processed now get ready to receive your products.\r\n\r\nYour Order ID: {{order_id}}','Greetings from {{site_name}}\r\nYour Order is on processed now get ready to receive your products.\r\n\r\nYour Order ID: {{order_id}}','Greetings from {{site_name}}\r\n{{order_id}} order is on processed now get ready to receive your products.','{\"order_id\":\"Order ID\"}',1,NULL,NULL,0,NULL,0,'2021-11-03 06:00:00','2024-10-02 22:46:40'),(19,'ORDER_DISPATCHED_CONFIRMATION','Send Order Dispatched Alert','Order Dispatched Alert',NULL,'Greetings from {{site_name}}\r\nYour Order has been dispatched please receive your products.\r\n\r\nYour Order ID: {{order_id}}','Greetings from {{site_name}}\r\nYour Order has been dispatched please receive your products.\r\n\r\nYour Order ID: {{order_id}}','Greetings from {{site_name}}\r\n{{order_id}} order has been dispatched please receive your products.','{\"order_id\":\"Order ID\"}',1,NULL,NULL,0,NULL,0,'2021-11-03 06:00:00','2024-10-02 22:46:09'),(20,'ORDER_CANCELLATION_CONFIRMATION','Send Cancellation Alert','Cancellation Alert',NULL,'Greetings from {{site_name}}. We are sorry to say that we couldn\'<span style=\"color: rgb(33, 37, 41); font-size: 1rem;\">t accept your order now.&nbsp; <br>Your order has been canceled.<br><br>Your Order ID: {{order_id}}</span>','Greetings from {{site_name}}. \r\n\r\nYour order will be canceled.....\r\n\r\nYour Order ID: {{order_id}}','{{order_id}} order has been canceled by {{site_name}}','{\"order_id\":\"Order ID\"}',1,NULL,NULL,0,NULL,0,'2021-11-03 06:00:00','2024-10-02 22:44:13'),(22,'ORDER_DELIVERY_CONFIRMATION','Send Order Delivery Confirmation','Order Delivery Confirmation',NULL,'Greetings from {{site_name}}\r\nYour order has been delivered. Thanks for your purchase from us.\r\nOrder Id :{{order_id}}','Greetings from {{site_name}}\r\nYour order has been delivered. Thanks for your purchase from us.\r\nOrder Id :{{order_id}}','{{order_id}} order has been delivered from {{site_name}}.','{\"trx\":\"Transaction Number\", \"order_id\":\"Order Track Number\",\"charge\":\"Charge Amount\"}',1,NULL,NULL,0,NULL,0,'2021-11-03 06:00:00','2024-10-02 22:45:30'),(25,'REVIEW_APPROVE','Approved Review','Your Review is Approved','Your Review is Approved','<div style=\"font-family: Montserrat, sans-serif;\"><div>Your review submission has been approved.</div><div>Product Name:{{product_name}}.</div></div>','Your review submission has been approved.\r\nProduct Name:{{product_name}}.','Your review submission has been approved.\r\nProduct Name:{{product_name}}.','{\"product_name\":\"Review Product Name\"}',1,'Your Review is Approved','Your Review is Approved',0,'Your Review is Approved',0,'2021-11-03 00:00:00','2025-02-13 01:50:41'),(26,'REVIEW_REJECT','Rejected Review','Your Review is Rejected','Your Review is Rejected','<div style=\"\"><div>Your review submission has been rejected.</div><div>Product Name:{{product_name}}.</div><div>Rejection Reason: {{rejected_reason}}</div></div>','Your review submission has been rejected.\r\nProduct Name:{{product_name}}.\r\nRejection Reason: {{rejected_reason}}','Your review submission has been rejected.\r\nProduct Name:{{product_name}}.\r\nRejection Reason: {{rejected_reason}}','{\"product_name\":\"Review Product Name\",\"rejected_reason\":\"Reviewe Rejected Reason\"}',1,NULL,NULL,0,'Your Review is Rejected',0,'2021-11-03 00:00:00','2025-02-13 01:47:00'),(27,'ORDER_PLACED','Order Placed Confirmation','Order placed successfully',NULL,'<p data-start=\"62\" data-end=\"78\">Dear Customer,</p><p data-start=\"80\" data-end=\"196\">Great news! Your order has been successfully placed and is now being processed. You’ll receive your products soon.</p><p data-start=\"198\" data-end=\"238\"><strong data-start=\"198\" data-end=\"215\">Order Number:</strong> <strong data-start=\"216\" data-end=\"236\">{{order_number}}</strong></p><p data-start=\"240\" data-end=\"347\"><a data-start=\"243\" data-end=\"291\" rel=\"noopener\">View your order details: {{ order_details_url }}</a><br data-start=\"291\" data-end=\"294\"><a data-start=\"297\" data-end=\"345\" rel=\"noopener\">Track your order status:&nbsp;{{ order_track_url }}</a></p><p data-start=\"349\" data-end=\"392\">Thank you for choosing <strong data-start=\"372\" data-end=\"389\">{{site_name}}</strong>!</p><p data-start=\"394\" data-end=\"432\" data-is-only-node=\"\" data-is-last-node=\"\">Best regards,<br data-start=\"407\" data-end=\"410\"><strong data-start=\"410\" data-end=\"432\" data-is-last-node=\"\">{{site_name}} Team</strong></p>','Your order has been successfully placed!\r\nOrder Number: {{order_number}}\r\nView Order Details  : {{order_details_url}}','Your order has been successfully placed!\r\n\r\nOrder Number: {{order_number}}\r\n\r\nView Order Details  : {{order_details_url}}\r\n Track Your Order :{{order_track_url}}\r\n\r\nThank you for choosing {{site_name}}!','{\r\n\"order_number\":\"Order Number\",\r\n\"order_details_url\":\"Order Details Url\",\r\n\"order_track_url\":\"Order Tracking Url\"\r\n}',1,NULL,NULL,0,NULL,0,'2021-11-03 00:00:00','2025-03-24 18:51:07'),(28,'ORDER_RETURNED_CONFIRMATION','Send Return Alert','Returned Alert',NULL,'Greetings from {{site_name}}. We are sorry to inform you that your order has been returned.<span style=\"color: rgb(33, 37, 41); font-size: 1rem;\"><br><br>Your Order ID: {{order_id}}</span>','Greetings from {{site_name}}. \r\n\r\nWe are sorry to inform you that your order has been returned.\r\n\r\nYour Order ID: {{order_id}}','{{order_id}} order has been returned','{\"order_id\":\"Order ID\"}',1,NULL,NULL,0,NULL,0,'2021-11-03 00:00:00','2025-09-10 05:39:17');
/*!40000 ALTER TABLE `notification_templates` ENABLE KEYS */;
DROP TABLE IF EXISTS `offer_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_category` (
  `offer_id` int NOT NULL DEFAULT '0',
  `category_id` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `offer_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `offer_category` ENABLE KEYS */;
DROP TABLE IF EXISTS `offer_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offer_product` (
  `offer_id` int NOT NULL DEFAULT '0',
  `product_id` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `offer_product` DISABLE KEYS */;
/*!40000 ALTER TABLE `offer_product` ENABLE KEYS */;
DROP TABLE IF EXISTS `offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `campaign_id` int DEFAULT '0',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_type` tinyint(1) NOT NULL COMMENT '1=percent, 2=fixed_cart, 3=fixed_product',
  `amount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=active, 0=inactive',
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `priority` int NOT NULL DEFAULT '1' COMMENT 'Lower number = higher priority',
  `apply_once_per_cart` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Apply offer once per cart',
  `show_on_section` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `offers` DISABLE KEYS */;
/*!40000 ALTER TABLE `offers` ENABLE KEYS */;
DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `variation_id` int DEFAULT '0',
  `attribute_values` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` decimal(28,8) NOT NULL,
  `subtotal` decimal(28,8) NOT NULL,
  `total_tax` decimal(10,0) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipping_method_id` int DEFAULT '0',
  `order_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT '0',
  `guest_id` int DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'please check status constants',
  `payment_status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1/paid...0/unpaid',
  `subtotal` decimal(28,8) NOT NULL,
  `shipping_charge` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `total_tax` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `discount` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `total` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `cod` tinyint(1) NOT NULL DEFAULT '0',
  `coupon_id` int DEFAULT '0',
  `shipping_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempname` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'template name',
  `secs` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `seo_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'HOME','/','templates.basic.','[\"highlight\",\"popular_categories\",\"top_selling_product\",\"brand\",\"latest_product\",\"feature\",\"top_deals\",\"limited_stock\",\"testimonial\",\"video_feature\",\"special_offer\",\"blog\",\"cta\"]',NULL,1,'2020-07-11 00:23:58','2026-05-06 23:42:05'),(2,'Contact','contact','templates.basic.',NULL,NULL,1,'2020-10-21 19:14:53','2026-03-13 09:07:04'),(3,'Products','products','templates.basic.',NULL,NULL,1,'2025-06-02 18:28:56','2025-10-26 02:03:46'),(4,'Blog','blogs','templates.basic.',NULL,NULL,1,'2025-09-10 23:53:55','2025-10-24 19:46:13'),(10,'About','about','templates.basic.','[\"about\",\"testimonial\",\"video_feature\"]',NULL,0,'2025-11-01 23:02:24','2026-05-10 23:28:54');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_attributes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_attributes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL DEFAULT '0',
  `attribute_id` int unsigned NOT NULL DEFAULT '0',
  `is_visible` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_attributes` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_attributes` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_cross_sells`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_cross_sells` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL DEFAULT '0',
  `cross_sell_product_id` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_cross_sells` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_cross_sells` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_downloadable_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_downloadable_files` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT '0',
  `product_variation_id` int NOT NULL DEFAULT '0',
  `file_path` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_downloadable_files` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_downloadable_files` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_groupeds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_groupeds` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT '0',
  `grouped_product_id` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_groupeds` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_groupeds` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT '0',
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT '0',
  `for_variant` tinyint(1) NOT NULL DEFAULT '0',
  `variation_id` int DEFAULT '0',
  `video_link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_media` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_media` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_review_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_review_replies` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `product_review_id` int DEFAULT NULL,
  `admin_id` int DEFAULT NULL,
  `images` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_review_replies` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_review_replies` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT '0',
  `product_id` int unsigned NOT NULL DEFAULT '0',
  `review` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rating` int NOT NULL DEFAULT '0',
  `is_viewed` tinyint unsigned NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'default 0 == pending, and others\r\n',
  `images` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `reject_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_reviews` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_up_sells`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_up_sells` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL DEFAULT '0',
  `up_sell_product_id` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_up_sells` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_up_sells` ENABLE KEYS */;
DROP TABLE IF EXISTS `product_variations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL DEFAULT '0',
  `attribute_values` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `regular_price` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `sale_price` decimal(28,8) NOT NULL DEFAULT '0.00000000',
  `sku` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gtin` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inventory_type` tinyint(1) NOT NULL DEFAULT '0',
  `min_cart_quantity` int NOT NULL DEFAULT '0',
  `max_cart_quantity` int NOT NULL DEFAULT '0',
  `allow_backorder` tinyint NOT NULL DEFAULT '0',
  `weight` int NOT NULL DEFAULT '0',
  `stock_quantity` int DEFAULT '0',
  `length` int NOT NULL DEFAULT '0',
  `width` int NOT NULL DEFAULT '0',
  `height` int NOT NULL DEFAULT '0',
  `shipping_class` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sale_is_scheduled` tinyint(1) DEFAULT '0',
  `schedule_sale_start` datetime DEFAULT NULL,
  `schedule_sale_end` datetime DEFAULT NULL,
  `stock_unit_id` int unsigned NOT NULL DEFAULT '0',
  `display_available` tinyint(1) DEFAULT '0',
  `display_stock_quantity` tinyint(1) DEFAULT '0',
  `min_stock_quantity` int DEFAULT '0',
  `low_stock_activity` tinyint(1) DEFAULT '0',
  `threshold_quantity` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `product_variations` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_variations` ENABLE KEYS */;
DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `brand_id` int NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `short_description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `specifications` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sample_pdf` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regular_price` decimal(28,8) DEFAULT '0.00000000',
  `sale_price` decimal(28,8) DEFAULT '0.00000000',
  `sale_is_scheduled` tinyint(1) DEFAULT '0',
  `schedule_sale_start` datetime DEFAULT NULL,
  `schedule_sale_end` datetime DEFAULT NULL,
  `tax_class` int DEFAULT '0',
  `tax_status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `show_tax` tinyint(1) NOT NULL DEFAULT '0',
  `sku` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gtin` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inventory_type` tinyint(1) DEFAULT '0',
  `stock_quantity` int DEFAULT '0',
  `cross_sell_quantity` int DEFAULT '0',
  `up_sell_quantity` int DEFAULT '0',
  `stock_unit_id` int unsigned NOT NULL DEFAULT '0',
  `display_available` tinyint(1) DEFAULT '0',
  `display_stock_quantity` tinyint(1) DEFAULT '0',
  `min_stock_quantity` int DEFAULT '0',
  `low_stock_activity` tinyint(1) DEFAULT '0',
  `threshold_quantity` int DEFAULT '0',
  `min_cart_quantity` int DEFAULT '1',
  `max_cart_quantity` int DEFAULT '1',
  `allow_backorder` tinyint(1) DEFAULT '1',
  `weight` decimal(10,2) DEFAULT '0.00',
  `length` decimal(10,2) DEFAULT '0.00',
  `width` decimal(10,2) DEFAULT '0.00',
  `height` decimal(10,2) DEFAULT '0.00',
  `shipping_class` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_text` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_type` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'simple',
  `collection_one` tinyint unsigned NOT NULL DEFAULT '0',
  `collection_two` tinyint unsigned NOT NULL DEFAULT '0',
  `show_deals` tinyint unsigned NOT NULL DEFAULT '0',
  `limited_stock` tinyint unsigned NOT NULL DEFAULT '0',
  `vehicle_year` year DEFAULT NULL,
  `vehicle_model` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_engine` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_engine_type` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `products` DISABLE KEYS */;
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
DROP TABLE IF EXISTS `shipping_classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipping_classes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `shipping_classes` DISABLE KEYS */;
/*!40000 ALTER TABLE `shipping_classes` ENABLE KEYS */;
DROP TABLE IF EXISTS `shipping_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipping_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'active=1, inactive=0',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `shipping_methods` DISABLE KEYS */;
/*!40000 ALTER TABLE `shipping_methods` ENABLE KEYS */;
DROP TABLE IF EXISTS `shipping_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipping_rates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipping_method_id` int NOT NULL DEFAULT '0',
  `shipping_zone_id` int NOT NULL DEFAULT '0',
  `amount` decimal(28,8) NOT NULL DEFAULT '0.00000000' COMMENT 'the shipping amount',
  `min_order_amount` decimal(28,8) DEFAULT '0.00000000',
  `max_order_amount` decimal(28,8) DEFAULT '0.00000000',
  `expected_delivery_days` int NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `is_cod` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'supports cod or not\r\n',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `shipping_rates` DISABLE KEYS */;
/*!40000 ALTER TABLE `shipping_rates` ENABLE KEYS */;
DROP TABLE IF EXISTS `shipping_zones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipping_zones` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `shipping_zones` DISABLE KEYS */;
/*!40000 ALTER TABLE `shipping_zones` ENABLE KEYS */;
DROP TABLE IF EXISTS `stock_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL DEFAULT '0',
  `product_variation_id` int unsigned DEFAULT '0',
  `order_id` int unsigned DEFAULT NULL,
  `change_quantity` int NOT NULL DEFAULT '0',
  `post_quantity` int NOT NULL DEFAULT '0',
  `remark` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `stock_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_logs` ENABLE KEYS */;
DROP TABLE IF EXISTS `stock_units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_units` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `stock_units` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_units` ENABLE KEYS */;
DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscribers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
DROP TABLE IF EXISTS `support_attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `support_attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `support_message_id` int unsigned NOT NULL DEFAULT '0',
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `support_attachments` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_attachments` ENABLE KEYS */;
DROP TABLE IF EXISTS `support_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `support_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `support_ticket_id` int unsigned NOT NULL DEFAULT '0',
  `admin_id` int unsigned NOT NULL DEFAULT '0',
  `message` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `support_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_messages` ENABLE KEYS */;
DROP TABLE IF EXISTS `support_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `support_tickets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT '0',
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ticket` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: Open, 1: Answered, 2: Replied, 3: Closed',
  `priority` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = Low, 2 = medium, 3 = heigh',
  `last_reply` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `support_tickets` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_tickets` ENABLE KEYS */;
DROP TABLE IF EXISTS `taxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `taxes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rate` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `taxes` DISABLE KEYS */;
/*!40000 ALTER TABLE `taxes` ENABLE KEYS */;
DROP TABLE IF EXISTS `update_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `update_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `update_log` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `update_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `update_logs` ENABLE KEYS */;
DROP TABLE IF EXISTS `user_logins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_logins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT '0',
  `user_ip` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `os` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `user_logins` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_logins` ENABLE KEYS */;
DROP TABLE IF EXISTS `user_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_notifications` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL DEFAULT '0',
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `click_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `user_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_notifications` ENABLE KEYS */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `firstname` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastname` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dial_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0: banned, 1: active',
  `ev` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: email unverified, 1: email verified',
  `sv` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: mobile unverified, 1: mobile verified',
  `profile_complete` tinyint(1) NOT NULL DEFAULT '0',
  `ver_code` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'stores verification code',
  `ver_code_send_at` datetime DEFAULT NULL COMMENT 'verification send time',
  `ban_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`,`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT '0',
  `session_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

