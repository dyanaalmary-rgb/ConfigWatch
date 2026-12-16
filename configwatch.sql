CREATE DATABASE IF NOT EXISTS configwatch
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE configwatch;

-- 1. جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    university_id VARCHAR(40) NOT NULL,
    department VARCHAR(100) NOT NULL,
    reason VARCHAR(500) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'operator',
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL
) ENGINE=InnoDB;

-- 2. جدول المضيفين / الخوادم
CREATE TABLE IF NOT EXISTS hosts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    added_by INT NULL,
    name VARCHAR(100) NOT NULL UNIQUE,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_hosts_user FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. جدول الملفات المراقبة
CREATE TABLE IF NOT EXISTS monitored_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    host_id INT NOT NULL,
    path VARCHAR(255) NOT NULL,
    monitoring_mode VARCHAR(20) NOT NULL,
    CONSTRAINT fk_files_host FOREIGN KEY (host_id) REFERENCES hosts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. جدول الخطوط المرجعية
CREATE TABLE IF NOT EXISTS baselines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_id INT NOT NULL,
    created_by INT NULL,
    sha256 VARCHAR(64) NOT NULL,
    permissions VARCHAR(10) NOT NULL,
    file_owner VARCHAR(60) NOT NULL,
    file_size BIGINT NOT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_baselines_file FOREIGN KEY (file_id) REFERENCES monitored_files(id) ON DELETE CASCADE,
    CONSTRAINT fk_baselines_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. جدول قواعد الخطورة
CREATE TABLE IF NOT EXISTS severity_rules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_by INT NULL,
    path_pattern VARCHAR(255) NOT NULL,
    severity VARCHAR(20) NOT NULL,
    CONSTRAINT fk_rules_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6. جدول أحداث التغيير
CREATE TABLE IF NOT EXISTS change_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_id INT NOT NULL,
    baseline_id INT NULL,
    rule_id INT NULL,
    change_type VARCHAR(30) NOT NULL,
    severity VARCHAR(20) NOT NULL,
    diff_summary VARCHAR(500) NOT NULL,
    status VARCHAR(20) NOT NULL,
    detected_at DATETIME NOT NULL,
    CONSTRAINT fk_events_file FOREIGN KEY (file_id) REFERENCES monitored_files(id) ON DELETE CASCADE,
    CONSTRAINT fk_events_baseline FOREIGN KEY (baseline_id) REFERENCES baselines(id) ON DELETE SET NULL,
    CONSTRAINT fk_events_rule FOREIGN KEY (rule_id) REFERENCES severity_rules(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 7. جدول طلبات المراجعة
CREATE TABLE IF NOT EXISTS review_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL UNIQUE,
    requested_by INT NULL,
    reviewed_by INT NULL,
    decision VARCHAR(20) NOT NULL,
    requested_at DATETIME NOT NULL,
    decided_at DATETIME NULL,
    CONSTRAINT fk_reviews_event FOREIGN KEY (event_id) REFERENCES change_events(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_req_by FOREIGN KEY (requested_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_reviews_rev_by FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 8. جدول التغييرات المعتمدة مسبقاً
CREATE TABLE IF NOT EXISTS preapproved_changes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_id INT NOT NULL,
    approved_by INT NULL,
    reason VARCHAR(255) NOT NULL,
    starts_at DATETIME NOT NULL,
    ends_at DATETIME NOT NULL,
    CONSTRAINT fk_preapproved_file FOREIGN KEY (file_id) REFERENCES monitored_files(id) ON DELETE CASCADE,
    CONSTRAINT fk_preapproved_user FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 9. جدول سجلات التدقيق
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(60) NOT NULL,
    details VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;