-- ============================================================================
-- CRM System Database Schema (MySQL / MariaDB 10.4+)
-- Blueprint: CRM Hierarchy Trees & Core Modules (10 Core Modules)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `crm_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `crm_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. USERS & ROLE HIERARCHY (Level 1: admin, Level 2: manager, Level 3: member)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'manager', 'member') NOT NULL DEFAULT 'member',
  `manager_id` INT UNSIGNED NULL COMMENT 'Level 3 Team Member reports to Level 2 Manager; Level 2 reports to Level 1 Admin',
  `phone` VARCHAR(40) NULL,
  `job_title` VARCHAR(100) NULL,
  `department` VARCHAR(100) NULL,
  `location` VARCHAR(120) NULL,
  `bio` TEXT NULL,
  `avatar_color` VARCHAR(20) NOT NULL DEFAULT '#4f46e5',
  `avatar_path` VARCHAR(255) NULL,
  `theme_mode` ENUM('light', 'dark') NOT NULL DEFAULT 'light',
  `theme_color` VARCHAR(20) NOT NULL DEFAULT 'auto',
  `custom_color` VARCHAR(20) NULL,
  `notify_email` TINYINT(1) NOT NULL DEFAULT 1,
  `notify_tasks` TINYINT(1) NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_users_role` (`role`),
  INDEX `idx_users_manager` (`manager_id`),
  CONSTRAINT `fk_users_manager` FOREIGN KEY (`manager_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 2. LEAD SOURCES (Admin Configurable)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lead_sources`;
CREATE TABLE `lead_sources` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL UNIQUE,
  `color` VARCHAR(20) NOT NULL DEFAULT '#0ea5e9',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 3. PIPELINE STAGES (Admin Configurable)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `pipeline_stages`;
CREATE TABLE `pipeline_stages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `probability` TINYINT UNSIGNED NOT NULL DEFAULT 20 COMMENT 'Win probability % (0-100)',
  `color` VARCHAR(20) NOT NULL DEFAULT '#6366f1',
  `stage_type` ENUM('open', 'won', 'lost') NOT NULL DEFAULT 'open',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 4. COMPANIES (Module 05: Parent Organization Records)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `companies`;
CREATE TABLE `companies` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `industry` VARCHAR(100) NULL,
  `website` VARCHAR(200) NULL,
  `phone` VARCHAR(40) NULL,
  `email` VARCHAR(160) NULL,
  `address` TEXT NULL,
  `city` VARCHAR(100) NULL,
  `country` VARCHAR(100) NULL,
  `annual_revenue` DECIMAL(15, 2) NULL,
  `employee_count` INT UNSIGNED NULL,
  `owner_id` INT UNSIGNED NULL,
  `created_by` INT UNSIGNED NULL,
  `notes` TEXT NULL,
  `deleted_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_companies_owner` (`owner_id`),
  INDEX `idx_companies_name` (`name`),
  INDEX `idx_companies_deleted` (`deleted_at`),
  CONSTRAINT `fk_companies_owner` FOREIGN KEY (`owner_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_companies_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 5. CONTACTS (Module 04: Individual Customer Profiles)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `contacts`;
CREATE TABLE `contacts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `company_id` INT UNSIGNED NULL,
  `first_name` VARCHAR(80) NOT NULL,
  `last_name` VARCHAR(80) NOT NULL,
  `email` VARCHAR(160) NULL,
  `phone` VARCHAR(40) NULL,
  `mobile` VARCHAR(40) NULL,
  `job_title` VARCHAR(100) NULL,
  `department` VARCHAR(100) NULL,
  `lead_source_id` INT UNSIGNED NULL,
  `owner_id` INT UNSIGNED NULL,
  `created_by` INT UNSIGNED NULL,
  `status` ENUM('active', 'inactive', 'vip') NOT NULL DEFAULT 'active',
  `address` TEXT NULL,
  `notes` TEXT NULL,
  `deleted_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_contacts_company` (`company_id`),
  INDEX `idx_contacts_owner` (`owner_id`),
  INDEX `idx_contacts_email` (`email`),
  INDEX `idx_contacts_deleted` (`deleted_at`),
  CONSTRAINT `fk_contacts_company` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_contacts_source` FOREIGN KEY (`lead_source_id`) REFERENCES `lead_sources`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_contacts_owner` FOREIGN KEY (`owner_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_contacts_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 6. LEADS (Module 03: Sales Intake & Conversion Workflow)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `leads`;
CREATE TABLE `leads` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(140) NOT NULL,
  `company_name` VARCHAR(160) NULL,
  `email` VARCHAR(160) NULL,
  `phone` VARCHAR(40) NULL,
  `job_title` VARCHAR(100) NULL,
  `lead_source_id` INT UNSIGNED NULL,
  `status` ENUM('new', 'contacted', 'qualified', 'unqualified', 'converted') NOT NULL DEFAULT 'new',
  `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
  `estimated_value` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `owner_id` INT UNSIGNED NULL,
  `assigned_by` INT UNSIGNED NULL,
  `created_by` INT UNSIGNED NULL,
  `converted_company_id` INT UNSIGNED NULL,
  `converted_contact_id` INT UNSIGNED NULL,
  `converted_deal_id` INT UNSIGNED NULL,
  `converted_at` DATETIME NULL,
  `notes` TEXT NULL,
  `deleted_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_leads_status` (`status`),
  INDEX `idx_leads_priority` (`priority`),
  INDEX `idx_leads_owner` (`owner_id`),
  INDEX `idx_leads_deleted` (`deleted_at`),
  CONSTRAINT `fk_leads_source` FOREIGN KEY (`lead_source_id`) REFERENCES `lead_sources`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_leads_owner` FOREIGN KEY (`owner_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_leads_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_leads_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_leads_conv_company` FOREIGN KEY (`converted_company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_leads_conv_contact` FOREIGN KEY (`converted_contact_id`) REFERENCES `contacts`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 7. DEALS / SALES PIPELINE (Module 06)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `deals`;
CREATE TABLE `deals` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(180) NOT NULL,
  `company_id` INT UNSIGNED NULL,
  `contact_id` INT UNSIGNED NULL,
  `lead_id` INT UNSIGNED NULL,
  `stage_id` INT UNSIGNED NOT NULL,
  `value` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
  `expected_close_date` DATE NULL,
  `closed_at` DATETIME NULL,
  `lost_reason` VARCHAR(255) NULL,
  `owner_id` INT UNSIGNED NULL,
  `created_by` INT UNSIGNED NULL,
  `description` TEXT NULL,
  `deleted_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_deals_stage` (`stage_id`),
  INDEX `idx_deals_owner` (`owner_id`),
  INDEX `idx_deals_company` (`company_id`),
  INDEX `idx_deals_contact` (`contact_id`),
  INDEX `idx_deals_deleted` (`deleted_at`),
  CONSTRAINT `fk_deals_company` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_deals_contact` FOREIGN KEY (`contact_id`) REFERENCES `contacts`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_deals_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_deals_stage` FOREIGN KEY (`stage_id`) REFERENCES `pipeline_stages`(`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_deals_owner` FOREIGN KEY (`owner_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_deals_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Add foreign key on leads.converted_deal_id after deals table exists
ALTER TABLE `leads`
  ADD CONSTRAINT `fk_leads_conv_deal` FOREIGN KEY (`converted_deal_id`) REFERENCES `deals`(`id`) ON DELETE SET NULL;

-- ----------------------------------------------------------------------------
-- 8. TASKS & FOLLOW-UPS (Module 07)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `tasks`;
CREATE TABLE `tasks` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(180) NOT NULL,
  `description` TEXT NULL,
  `task_type` ENUM('follow_up', 'call', 'meeting', 'email', 'proposal', 'other') NOT NULL DEFAULT 'follow_up',
  `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
  `status` ENUM('pending', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `due_date` DATETIME NOT NULL,
  `reminder_at` DATETIME NULL,
  `completed_at` DATETIME NULL,
  `assigned_to` INT UNSIGNED NULL,
  `assigned_by` INT UNSIGNED NULL,
  `related_type` ENUM('lead', 'contact', 'company', 'deal') NULL,
  `related_id` INT UNSIGNED NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_tasks_assigned` (`assigned_to`),
  INDEX `idx_tasks_status` (`status`),
  INDEX `idx_tasks_due` (`due_date`),
  INDEX `idx_tasks_related` (`related_type`, `related_id`),
  CONSTRAINT `fk_tasks_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_tasks_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 9. ACTIVITIES & CHRONOLOGICAL TIMELINE (Module 08)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `activities`;
CREATE TABLE `activities` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `activity_type` ENUM('call', 'meeting', 'email', 'note', 'status_change', 'deal_stage', 'task_completed', 'conversion') NOT NULL DEFAULT 'note',
  `subject` VARCHAR(180) NOT NULL,
  `description` TEXT NULL,
  `outcome` VARCHAR(120) NULL,
  `scheduled_at` DATETIME NULL,
  `duration_minutes` INT UNSIGNED NULL,
  `related_type` ENUM('lead', 'contact', 'company', 'deal') NOT NULL,
  `related_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_activities_related` (`related_type`, `related_id`),
  INDEX `idx_activities_user` (`user_id`),
  INDEX `idx_activities_created` (`created_at`),
  CONSTRAINT `fk_activities_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 10. CUSTOM FIELDS & VALUES (Module 10: Admin Panel Custom Customer Fields)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `custom_fields`;
CREATE TABLE `custom_fields` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `entity_type` ENUM('lead', 'contact', 'company', 'deal') NOT NULL,
  `field_label` VARCHAR(100) NOT NULL,
  `field_key` VARCHAR(100) NOT NULL,
  `field_type` ENUM('text', 'number', 'date', 'select', 'textarea') NOT NULL DEFAULT 'text',
  `options_json` TEXT NULL COMMENT 'JSON array for select options',
  `is_required` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_custom_field` (`entity_type`, `field_key`)
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `custom_field_values`;
CREATE TABLE `custom_field_values` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `custom_field_id` INT UNSIGNED NOT NULL,
  `entity_type` ENUM('lead', 'contact', 'company', 'deal') NOT NULL,
  `entity_id` INT UNSIGNED NOT NULL,
  `field_value` TEXT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_field_entity` (`custom_field_id`, `entity_type`, `entity_id`),
  INDEX `idx_cfv_entity` (`entity_type`, `entity_id`),
  CONSTRAINT `fk_cfv_field` FOREIGN KEY (`custom_field_id`) REFERENCES `custom_fields`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 11. SYSTEM SETTINGS & DATABASE BACKUPS LOG (Module 10)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `setting_key` VARCHAR(100) PRIMARY KEY,
  `setting_value` TEXT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `database_backups`;
CREATE TABLE `database_backups` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `filename` VARCHAR(200) NOT NULL,
  `file_size_bytes` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `backup_type` ENUM('manual', 'scheduled') NOT NULL DEFAULT 'manual',
  `created_by` INT UNSIGNED NULL,
  `status` ENUM('completed', 'failed') NOT NULL DEFAULT 'completed',
  `notes` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_backups_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 12. IN-APP NOTIFICATIONS
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `message` TEXT NULL,
  `link` VARCHAR(255) NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_notif_user_read` (`user_id`, `is_read`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 13. AUDIT / SECURITY LOGS (Module 01)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `security_logs`;
CREATE TABLE `security_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL,
  `email` VARCHAR(160) NULL,
  `event_type` VARCHAR(80) NOT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `details` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_seclogs_user` (`user_id`),
  INDEX `idx_seclogs_throttle` (`email`, `event_type`, `created_at`),
  CONSTRAINT `fk_seclogs_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 14. MONTHLY SALES TARGETS / QUOTAS (Analytics & Management)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `sales_targets`;
CREATE TABLE `sales_targets` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `target_month` CHAR(7) NOT NULL COMMENT 'YYYY-MM',
  `target_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `created_by` INT UNSIGNED NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_user_month` (`user_id`, `target_month`),
  CONSTRAINT `fk_targets_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_targets_creator` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------------
-- 15. INTERNAL TEAM CHAT MESSAGES (Connects Admin, Manager & Member Panels)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `chat_messages`;
CREATE TABLE `chat_messages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `sender_id` INT UNSIGNED NOT NULL,
  `receiver_id` INT UNSIGNED NULL COMMENT 'NULL = Shared #All-Team channel',
  `channel` ENUM('team', 'direct') NOT NULL DEFAULT 'direct',
  `message` TEXT NOT NULL,
  `attachment_path` VARCHAR(255) NULL,
  `attachment_name` VARCHAR(255) NULL,
  `attachment_type` VARCHAR(30) NULL COMMENT 'image, video, pdf, document',
  `attachment_size` INT UNSIGNED NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `is_edited` TINYINT(1) NOT NULL DEFAULT 0,
  `is_deleted` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_chat_channel` (`channel`, `created_at`),
  INDEX `idx_chat_pair` (`sender_id`, `receiver_id`, `created_at`),
  INDEX `idx_chat_unread` (`receiver_id`, `is_read`),
  CONSTRAINT `fk_chat_sender` FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_chat_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;
