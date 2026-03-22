-- ============================================================
--  AVISHKAR '26 — Complete Database Schema
--  Single authoritative SQL file — run once on a fresh DB
--  Generated: 2026-03-21
-- ============================================================

CREATE DATABASE IF NOT EXISTS `aavishkar_db`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `aavishkar_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- ── 1. USERS ─────────────────────────────────────────────────
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `name`          VARCHAR(100) NOT NULL,
  `email`         VARCHAR(150) NOT NULL UNIQUE,
  `phone`         VARCHAR(20),
  `password`      VARCHAR(255),
  `auth_provider` VARCHAR(50)  DEFAULT 'manual',
  `provider_id`   VARCHAR(100),
  `profile_pic`   VARCHAR(255),
  `role`          ENUM('user','admin','super_admin') DEFAULT 'user',
  `is_active`     TINYINT(1) DEFAULT 1,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 2. EVENTS ────────────────────────────────────────────────
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `title`            VARCHAR(200) NOT NULL,
  `description`      TEXT NOT NULL,
  `category`         ENUM('workshop','competition','other') DEFAULT 'workshop',
  `event_date`       DATE,
  `event_time`       TIME,
  `venue`            VARCHAR(150),
  `fee`              DECIMAL(10,2) DEFAULT 0.00,
  `total_seats`      INT DEFAULT 0,
  `registered_seats` INT DEFAULT 0,
  `image_url`        VARCHAR(255),
  `created_at`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 3. PAYMENTS ──────────────────────────────────────────────
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`        INT NOT NULL,
  `amount`         DECIMAL(10,2) NOT NULL,
  `currency`       VARCHAR(10) DEFAULT 'INR',
  `transaction_id` VARCHAR(100),
  `gateway`        VARCHAR(50),
  `status`         ENUM('pending','success','failed') DEFAULT 'pending',
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 4. REGISTRATIONS ─────────────────────────────────────────
DROP TABLE IF EXISTS `registrations`;
CREATE TABLE `registrations` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`      INT NOT NULL,
  `event_id`     INT NOT NULL,
  `payment_id`   INT NULL,
  `qrcode_hash`  VARCHAR(255),
  `status`       ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`event_id`)   REFERENCES `events`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`payment_id`) REFERENCES `payments`(`id`) ON DELETE SET NULL,
  UNIQUE KEY `user_event_unique` (`user_id`,`event_id`)
) ENGINE=InnoDB;

-- ── 5. CONTACTS ──────────────────────────────────────────────
DROP TABLE IF EXISTS `contacts`;
CREATE TABLE `contacts` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `subject`    VARCHAR(200),
  `message`    TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 6. SPONSORS ──────────────────────────────────────────────
DROP TABLE IF EXISTS `sponsors`;
CREATE TABLE `sponsors` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(100) NOT NULL,
  `tier`        ENUM('Title','Gold','Silver','Bronze') DEFAULT 'Bronze',
  `logo_url`    VARCHAR(255),
  `description` TEXT,
  `website_url` VARCHAR(255),
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 7. ADMIN MODULES ─────────────────────────────────────────
DROP TABLE IF EXISTS `admin_modules`;
CREATE TABLE `admin_modules` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `module_key`  VARCHAR(60) NOT NULL UNIQUE,
  `module_name` VARCHAR(100) NOT NULL,
  `icon`        VARCHAR(80) DEFAULT 'fas fa-circle',
  `route`       VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

-- ── 8. ADMIN PERMISSIONS ─────────────────────────────────────
DROP TABLE IF EXISTS `admin_permissions`;
CREATE TABLE `admin_permissions` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`   INT NOT NULL,
  `module_id` INT NOT NULL,
  FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`)         ON DELETE CASCADE,
  FOREIGN KEY (`module_id`) REFERENCES `admin_modules`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `user_module_unique` (`user_id`,`module_id`)
) ENGINE=InnoDB;

-- ── 9. DEPARTMENTS ───────────────────────────────────────────
DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(100) NOT NULL,
  `description` VARCHAR(255),
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── 10. ADMIN ↔ DEPARTMENTS ──────────────────────────────────
DROP TABLE IF EXISTS `admin_departments`;
CREATE TABLE `admin_departments` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`       INT NOT NULL,
  `department_id` INT NOT NULL,
  FOREIGN KEY (`user_id`)       REFERENCES `users`(`id`)       ON DELETE CASCADE,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `user_dept_unique` (`user_id`,`department_id`)
) ENGINE=InnoDB;

-- ── 11. ACCOUNT ENTRIES ──────────────────────────────────────
DROP TABLE IF EXISTS `account_entries`;
CREATE TABLE `account_entries` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NOT NULL,
  `added_by`      INT NOT NULL,
  `type`          ENUM('credit','debit') NOT NULL,
  `amount`        DECIMAL(10,2) NOT NULL,
  `description`   VARCHAR(300) NOT NULL,
  `receipt_path`  VARCHAR(255),
  `entry_date`    DATE NOT NULL,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`added_by`)      REFERENCES `users`(`id`)       ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 12. TEAM ROLES (Admin Hierarchy) ─────────────────────────
DROP TABLE IF EXISTS `team_roles`;
CREATE TABLE `team_roles` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `role_key`  VARCHAR(60) NOT NULL UNIQUE,
  `role_name` VARCHAR(100) NOT NULL,
  `tier`      TINYINT NOT NULL COMMENT '1=Super Admin … 5=Volunteer',
  `color`     VARCHAR(20) DEFAULT '#6c757d',
  `icon`      VARCHAR(60) DEFAULT 'fas fa-user'
) ENGINE=InnoDB;

-- ── 13. TEAM MEMBERS ─────────────────────────────────────────
DROP TABLE IF EXISTS `team_members`;
CREATE TABLE `team_members` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`       INT DEFAULT NULL,
  `role_id`       INT NOT NULL,
  `department_id` INT DEFAULT NULL,
  `reports_to`    INT DEFAULT NULL,
  `name`          VARCHAR(100) NOT NULL,
  `email`         VARCHAR(150),
  `phone`         VARCHAR(20),
  `photo`         VARCHAR(255),
  `is_active`     TINYINT DEFAULT 1,
  `joined_at`     DATE DEFAULT NULL,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`role_id`)       REFERENCES `team_roles`(`id`)   ON DELETE RESTRICT,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`)  ON DELETE SET NULL,
  FOREIGN KEY (`reports_to`)    REFERENCES `team_members`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`user_id`)       REFERENCES `users`(`id`)        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── 14. TASKS ────────────────────────────────────────────────
DROP TABLE IF EXISTS `tasks`;
CREATE TABLE `tasks` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `title`       VARCHAR(200) NOT NULL,
  `description` TEXT,
  `assigned_to` INT NOT NULL,
  `assigned_by` INT NOT NULL,
  `priority`    ENUM('low','medium','high','urgent') DEFAULT 'medium',
  `status`      ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `due_date`    DATE,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`assigned_to`) REFERENCES `team_members`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`)        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── 15. TASK FOLLOWUPS ───────────────────────────────────────
DROP TABLE IF EXISTS `task_followups`;
CREATE TABLE `task_followups` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `task_id`       INT NOT NULL,
  `updated_by`    INT NOT NULL,
  `note`          TEXT,
  `status_change` VARCHAR(50),
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`task_id`)    REFERENCES `tasks`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ═══════════════════════════════════════════════════════════
--  SEED DATA
-- ═══════════════════════════════════════════════════════════

-- Default Super Admin (password: admin@123)
INSERT INTO `users` (`name`,`email`,`password`,`role`) VALUES
  ('Super Admin','admin@aavishkar.com','$2y$10$wE/.7W2j80w1M.r1jT.4b.qYgRXYaXmS4zGq9C2lU0C1e/0zM/Azy','super_admin');

-- Admin Modules
INSERT INTO `admin_modules` (`module_key`,`module_name`,`icon`,`route`) VALUES
  ('dashboard',       'Dashboard',        'fas fa-tachometer-alt',    '/admin/index'),
  ('users',           'Users',            'fas fa-users',             '/admin/users'),
  ('events',          'Events',           'fas fa-calendar-alt',      '/admin/events'),
  ('registrations',   'Registrations',    'fas fa-ticket-alt',        '/admin/registrations'),
  ('payments',        'Payments',         'fas fa-rupee-sign',        '/admin/payments'),
  ('contacts',        'Contact Msgs',     'fas fa-envelope',          '/admin/contacts'),
  ('accounts',        'Accounts',         'fas fa-wallet',            '/admin/accounts'),
  ('team_management', 'Team Management',  'fas fa-sitemap',           '/admin/team_management'),
  ('tasks',           'Tasks',            'fas fa-tasks',             '/admin/tasks'),
  ('manage_admins',   'Manage Admins',    'fas fa-user-shield',       '/admin/manage_admins');

-- Team Hierarchy Roles
INSERT INTO `team_roles` (`role_key`,`role_name`,`tier`,`color`,`icon`) VALUES
  ('super_admin',          'Super Admin',                    1,'#ffc107','fas fa-shield-alt'),
  ('event_faculty_coord',  'Event Faculty Coordinator',      2,'#0dcaf0','fas fa-chalkboard-teacher'),
  ('event_student_coord',  'Event Student Coordinator',      2,'#0d6efd','fas fa-user-graduate'),
  ('event_student_colead', 'Event Student Co-Lead',          2,'#6f42c1','fas fa-users-cog'),
  ('team_lead',            'Team Lead',                      3,'#20c997','fas fa-sitemap'),
  ('dept_faculty_coord',   'Department Faculty Coordinator', 4,'#fd7e14','fas fa-university'),
  ('dept_student_coord',   'Department Student Coordinator', 4,'#e83e8c','fas fa-user-tie'),
  ('volunteer',            'Volunteer',                      5,'#adb5bd','fas fa-hand-holding-heart');

-- Departments
INSERT INTO `departments` (`name`,`description`) VALUES
  ('Centralised Avishkar Account','Main centralised account managed by Super Admin'),
  ('CS Department',               'Computer Science department account'),
  ('IT Department',               'Information Technology department account'),
  ('Mechanical Department',       'Mechanical Engineering department account'),
  ('Electronics Department',      'Electronics & Telecommunication department account');

-- Sample Events
INSERT INTO `events` (`title`,`description`,`category`,`event_date`,`event_time`,`venue`,`fee`,`total_seats`) VALUES
  ('Web Dev Workshop',  'Learn modern web technologies','workshop',   '2026-04-09','09:00:00','Main Hall',   0.00,100),
  ('Hackathon 2026',    '24-hour hackathon challenge',  'competition','2026-04-09','10:00:00','Lab Complex',200.00, 60),
  ('AI & ML Talk',      'Introduction to AI and ML',   'other',      '2026-04-10','11:00:00','Seminar Room', 0.00,150);
