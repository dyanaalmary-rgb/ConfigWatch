-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- مضيف: 127.0.0.1:3306
-- وقت الجيل: 16 ديسمبر 2026 الساعة 16:29
-- إصدار الخادم: 8.4.7
-- نسخة PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- قاعدة بيانات: `configwatch`
--

-- --------------------------------------------------------

--
-- بنية الجدول `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `details` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- إرجاع أو استيراد بيانات الجدول `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `details`, `created_at`) VALUES
(1, 1, 'SYSTEM_INIT', 'ConfigWatch database verified with structured baseline and event data', '2026-12-10 08:00:00'),
(2, 1, 'BASELINE_CREATED', 'Captured SHA-256 baselines, permissions, owners, and file sizes across hosts', '2026-12-10 09:30:00'),
(3, 2, 'DRIFT_DETECTED', 'Detected configuration modification, permission drift, and missing file event', '2026-12-14 15:10:00'),
(4, 3, 'SECURITY_REVIEW', 'Evaluated change events against severity and approval workflow states', '2026-12-15 10:45:00'),
(5, 4, 'AUDIT_EXPORT', 'Exported SQL snapshot and verified integrity records for academic presentation', '2026-12-16 12:20:00');

-- --------------------------------------------------------

--
-- بنية الجدول `baselines`
--

DROP TABLE IF EXISTS `baselines`;
CREATE TABLE IF NOT EXISTS `baselines` (
  `id` int NOT NULL AUTO_INCREMENT,
  `file_id` int NOT NULL,
  `created_by` int DEFAULT NULL,
  `sha256` varchar(64) NOT NULL,
  `permissions` varchar(10) NOT NULL,
  `file_owner` varchar(60) NOT NULL,
  `file_size` bigint NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `file_id` (`file_id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- إرجاع أو استيراد بيانات الجدول `baselines`
--

INSERT INTO `baselines` (`id`, `file_id`, `created_by`, `sha256`, `permissions`, `file_owner`, `file_size`, `created_at`) VALUES
(1, 1, 1, '8f434346648f6b96df89dda901c5176b10a6d83961dd3c1ac88b59b2dc327aa4', '0644', 'root', 4096, '2026-12-10 09:30:00'),
(2, 2, 1, '2c26b46b68ffc68ff99b453c1d30413413422d706483bfa0f98a5e886266e7ae', '0600', 'root', 8192, '2026-12-10 09:35:00'),
(3, 3, 2, '4b227777d4dd1fc61c6f884f48641d02b4d121d3fd328cb08b5531fcacdabf8a', '0640', 'www-data', 2048, '2026-12-10 09:40:00'),
(4, 4, 2, 'ef2d127de37b942baad06145e54b0c619a1f22327b2ebbcfbec78f5564afe39d', '0644', 'root', 1536, '2026-12-10 09:45:00');

-- --------------------------------------------------------

--
-- بنية الجدول `change_events`
--

DROP TABLE IF EXISTS `change_events`;
CREATE TABLE IF NOT EXISTS `change_events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `file_id` int NOT NULL,
  `baseline_id` int DEFAULT NULL,
  `rule_id` int DEFAULT NULL,
  `change_type` varchar(30) NOT NULL,
  `severity` varchar(20) NOT NULL,
  `diff_summary` varchar(500) NOT NULL,
  `status` varchar(20) NOT NULL,
  `detected_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `file_id` (`file_id`),
  KEY `baseline_id` (`baseline_id`),
  KEY `rule_id` (`rule_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- إرجاع أو استيراد بيانات الجدول `change_events`
--

INSERT INTO `change_events` (`id`, `file_id`, `baseline_id`, `rule_id`, `change_type`, `severity`, `diff_summary`, `status`, `detected_at`) VALUES
(1, 1, 1, NULL, 'MODIFIED', 'HIGH', 'SHA-256 mismatch detected; PermitRootLogin changed from prohibit-password to no', 'PENDING_REVIEW', '2026-12-14 15:10:00'),
(2, 2, 2, NULL, 'PERMISSION_CHANGED', 'CRITICAL', 'File permissions changed from 0600 to 0666 on sensitive authentication configuration', 'UNDER_REVIEW', '2026-12-14 16:05:00'),
(3, 3, 3, NULL, 'MODIFIED', 'MEDIUM', 'Worker connection timeout updated within approved maintenance window', 'APPROVED', '2026-12-15 02:20:00'),
(4, 4, 4, NULL, 'DELETED', 'HIGH', 'Monitored configuration file missing compared to trusted baseline snapshot', 'OPEN', '2026-12-15 09:50:00');

-- --------------------------------------------------------

--
-- بنية الجدول `hosts`
--

DROP TABLE IF EXISTS `hosts`;
CREATE TABLE IF NOT EXISTS `hosts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `added_by` int DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `added_by` (`added_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- إرجاع أو استيراد بيانات الجدول `hosts`
--

INSERT INTO `hosts` (`id`, `added_by`, `name`, `ip_address`, `created_at`) VALUES
(1, 1, 'prod-web-01.twintech-edu.org', NULL, '0000-00-00 00:00:00'),
(2, 1, 'auth-db-01.twintech-edu.org', NULL, '0000-00-00 00:00:00'),
(3, 2, 'edge-proxy-02.twintech-edu.org', NULL, '0000-00-00 00:00:00'),
(4, 4, 'backup-storage-01.twintech-edu.org', NULL, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- بنية الجدول `monitored_files`
--

DROP TABLE IF EXISTS `monitored_files`;
CREATE TABLE IF NOT EXISTS `monitored_files` (
  `id` int NOT NULL AUTO_INCREMENT,
  `host_id` int NOT NULL,
  `path` varchar(255) NOT NULL,
  `monitoring_mode` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `host_id` (`host_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- إرجاع أو استيراد بيانات الجدول `monitored_files`
--

INSERT INTO `monitored_files` (`id`, `host_id`, `path`, `monitoring_mode`) VALUES
(1, 1, '/etc/ssh/sshd_config', 'STRICT'),
(2, 2, '/etc/mysql/my.cnf', 'STRICT'),
(3, 3, '/etc/nginx/nginx.conf', 'BALANCED'),
(4, 4, '/etc/rsyncd.conf', 'BALANCED');

-- --------------------------------------------------------

--
-- بنية الجدول `preapproved_changes`
--

DROP TABLE IF EXISTS `preapproved_changes`;
CREATE TABLE IF NOT EXISTS `preapproved_changes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `file_id` int NOT NULL,
  `approved_by` int DEFAULT NULL,
  `reason` varchar(255) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `file_id` (`file_id`),
  KEY `approved_by` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `review_requests`
--

DROP TABLE IF EXISTS `review_requests`;
CREATE TABLE IF NOT EXISTS `review_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_id` int NOT NULL,
  `requested_by` int DEFAULT NULL,
  `reviewed_by` int DEFAULT NULL,
  `decision` varchar(20) NOT NULL,
  `requested_at` datetime NOT NULL,
  `decided_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_id` (`event_id`),
  KEY `requested_by` (`requested_by`),
  KEY `reviewed_by` (`reviewed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `severity_rules`
--

DROP TABLE IF EXISTS `severity_rules`;
CREATE TABLE IF NOT EXISTS `severity_rules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `created_by` int DEFAULT NULL,
  `path_pattern` varchar(255) NOT NULL,
  `severity` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `university_id` varchar(40) NOT NULL,
  `department` varchar(100) NOT NULL,
  `reason` varchar(500) NOT NULL,
  `role` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `phone`, `university_id`, `department`, `reason`, `role`, `status`, `created_at`) VALUES
(1, 'Dyana AL-Amry', 'dyana.alamry@twintech-edu.org', '$2y$10$6uFYg003LZy/K5bdVlvn3OKiTYAu5BmnQEiT8kM7uzo4dZEhNHqwW', '770000001', 'CW-1001', 'Computer Science', 'System security and integrity monitoring lead for ConfigWatch', 'admin', 'active', '2026-12-10 08:00:00'),
(2, 'Ahmed Mohammed', 'ahmed.mohammed@twintech-edu.org', '$2y$10$10dE/xQb6jTjZNVYk9HzgOJoy8IBh3hWP7lkasMjtGZneuoVQaKHO', '770000002', 'CW-1002', 'Infrastructure', 'Server operations and baseline verification engineer', 'engineer', 'active', '2026-12-10 08:15:00'),
(3, 'Sara Ali', 'sara.security@twintech-edu.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '770000003', 'CW-1003', 'Security Operations', 'Change event severity assessment and review approval', 'reviewer', 'active', '2026-12-10 08:30:00'),
(4, 'Omar Hassan', 'omar.ops@twintech-edu.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '770000004', 'CW-1004', 'Audit & Compliance', 'Scheduled scans and audit log reporting', 'auditor', 'active', '2026-12-10 08:45:00');

--
-- القيود المفروضة على الجداول الملقاة
--

--
-- قيود الجداول `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `baselines`
--
ALTER TABLE `baselines`
  ADD CONSTRAINT `baselines_ibfk_1` FOREIGN KEY (`file_id`) REFERENCES `monitored_files` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `baselines_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `change_events`
--
ALTER TABLE `change_events`
  ADD CONSTRAINT `change_events_ibfk_1` FOREIGN KEY (`file_id`) REFERENCES `monitored_files` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `change_events_ibfk_2` FOREIGN KEY (`baseline_id`) REFERENCES `baselines` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `change_events_ibfk_3` FOREIGN KEY (`rule_id`) REFERENCES `severity_rules` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `hosts`
--
ALTER TABLE `hosts`
  ADD CONSTRAINT `hosts_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `monitored_files`
--
ALTER TABLE `monitored_files`
  ADD CONSTRAINT `monitored_files_ibfk_1` FOREIGN KEY (`host_id`) REFERENCES `hosts` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `preapproved_changes`
--
ALTER TABLE `preapproved_changes`
  ADD CONSTRAINT `preapproved_changes_ibfk_1` FOREIGN KEY (`file_id`) REFERENCES `monitored_files` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `preapproved_changes_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `review_requests`
--
ALTER TABLE `review_requests`
  ADD CONSTRAINT `review_requests_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `change_events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `review_requests_ibfk_2` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `review_requests_ibfk_3` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `severity_rules`
--
ALTER TABLE `severity_rules`
  ADD CONSTRAINT `severity_rules_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
