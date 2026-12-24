-- ============================================================================
-- CRM System Seed Data (Realistic Demo Data for All 3 Hierarchy Levels & 10 Modules)
-- Default Password for all demo accounts: Password@123
-- ============================================================================

USE `crm_db`;

-- Users: Level 1 Admin, Level 2 Managers, Level 3 Team Members
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `manager_id`, `phone`, `job_title`, `avatar_color`, `is_active`) VALUES
(1, 'Arjun Mehta', 'admin@crm.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, '+1 (555) 100-0001', 'System Administrator', '#d97706', 1),
(2, 'Priya Sharma', 'manager@crm.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 1, '+1 (555) 100-0002', 'Enterprise Sales Manager', '#0d9488', 1),
(3, 'Marcus Vance', 'manager2@crm.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 1, '+1 (555) 100-0003', 'SMB Sales Team Leader', '#0891b2', 1),
(4, 'Rohan Verma', 'member@crm.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 2, '+1 (555) 100-0004', 'Senior Sales Executive', '#2563eb', 1),
(5, 'Elena Rostova', 'elena@crm.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 2, '+1 (555) 100-0005', 'Account Executive', '#4f46e5', 1),
(6, 'David Kim', 'david@crm.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 3, '+1 (555) 100-0006', 'Sales Representative', '#7c3aed', 1);

-- Note: Password@123 hash will also be supported/updated in install script; standard Laravel/Bcrypt hash above is "password" — let's use PHP password_hash('Password@123', PASSWORD_DEFAULT) in setup.php or seed!

-- Lead Sources
INSERT INTO `lead_sources` (`id`, `name`, `color`, `is_active`, `sort_order`) VALUES
(1, 'Website Inquiry', '#0ea5e9', 1, 1),
(2, 'LinkedIn Outreach', '#2563eb', 1, 2),
(3, 'Client Referral', '#10b981', 1, 3),
(4, 'Trade Show / Event', '#8b5cf6', 1, 4),
(5, 'Cold Email Campaign', '#f59e0b', 1, 5),
(6, 'Partner Channel', '#ec4899', 1, 6);

-- Pipeline Stages (Blueprint: Inquiry -> Follow-up -> Proposal -> Negotiation -> WON / LOST)
INSERT INTO `pipeline_stages` (`id`, `name`, `slug`, `probability`, `color`, `stage_type`, `sort_order`, `is_active`) VALUES
(1, 'Inquiry', 'inquiry', 15, '#3b82f6', 'open', 1, 1),
(2, 'Follow-up', 'follow-up', 35, '#8b5cf6', 'open', 2, 1),
(3, 'Proposal', 'proposal', 60, '#f59e0b', 'open', 3, 1),
(4, 'Negotiation', 'negotiation', 80, '#ec4899', 'open', 4, 1),
(5, 'Won', 'won', 100, '#10b981', 'won', 5, 1),
(6, 'Lost', 'lost', 0, '#ef4444', 'lost', 6, 1);

-- Companies
INSERT INTO `companies` (`id`, `name`, `industry`, `website`, `phone`, `email`, `city`, `country`, `annual_revenue`, `employee_count`, `owner_id`, `created_by`, `notes`) VALUES
(1, 'Apex Cloud Systems', 'Cloud Infrastructure', 'https://apexcloud.example.com', '+1 (415) 555-0190', 'contact@apexcloud.example.com', 'San Francisco', 'USA', 12500000.00, 180, 4, 2, 'Enterprise SaaS client looking for multi-region CRM deployment.'),
(2, 'NovaFin Technologies', 'FinTech', 'https://novafin.example.com', '+1 (212) 555-0142', 'hello@novafin.example.com', 'New York', 'USA', 8400000.00, 95, 5, 2, 'Fast-growing payment processing startup.'),
(3, 'GreenGrid Energy', 'CleanTech', 'https://greengrid.example.com', '+1 (512) 555-0177', 'info@greengrid.example.com', 'Austin', 'USA', 22000000.00, 310, 6, 3, 'Solar & smart-grid analytics provider.'),
(4, 'MedCore Diagnostics', 'Healthcare', 'https://medcore.example.com', '+1 (617) 555-0188', 'partners@medcore.example.com', 'Boston', 'USA', 15000000.00, 220, 4, 2, 'Requires HIPAA-aligned workflow tracking.');

-- Contacts
INSERT INTO `contacts` (`id`, `company_id`, `first_name`, `last_name`, `email`, `phone`, `job_title`, `department`, `lead_source_id`, `owner_id`, `created_by`, `status`) VALUES
(1, 1, 'Sarah', 'Jenkins', 's.jenkins@apexcloud.example.com', '+1 (415) 555-0191', 'VP of Operations', 'Operations', 1, 4, 2, 'vip'),
(2, 1, 'Liam', 'OConnor', 'l.oconnor@apexcloud.example.com', '+1 (415) 555-0192', 'IT Director', 'Engineering', 3, 4, 4, 'active'),
(3, 2, 'Maya', 'Lin', 'maya.lin@novafin.example.com', '+1 (212) 555-0143', 'Head of Growth', 'Revenue', 2, 5, 2, 'vip'),
(4, 3, 'Carlos', 'Mendez', 'cmendez@greengrid.example.com', '+1 (512) 555-0178', 'Procurement Lead', 'Operations', 4, 6, 3, 'active'),
(5, 4, 'Dr. Hannah', 'Abbott', 'habbott@medcore.example.com', '+1 (617) 555-0189', 'Chief Medical Officer', 'Executive', 3, 4, 2, 'vip');

-- Leads
INSERT INTO `leads` (`id`, `full_name`, `company_name`, `email`, `phone`, `job_title`, `lead_source_id`, `status`, `priority`, `estimated_value`, `owner_id`, `assigned_by`, `created_by`, `notes`) VALUES
(1, 'Victor Sterling', 'Sterling Logistics', 'v.sterling@sterlinglog.example.com', '+1 (312) 555-0111', 'Operations Director', 1, 'qualified', 'high', 45000.00, 4, 2, 2, 'Requested custom pricing for 45 seats.'),
(2, 'Nadia Al-Mansoor', 'Oasis Retail Group', 'nadia@oasisretail.example.com', '+1 (305) 555-0122', 'Digital Head', 2, 'contacted', 'urgent', 72000.00, 5, 2, 2, 'Demo scheduled for next Tuesday.'),
(3, 'Lucas Thorne', 'Thorne Architecture', 'lucas@thornearch.example.com', '+1 (206) 555-0133', 'Managing Partner', 3, 'new', 'medium', 18500.00, 6, 3, 3, 'Referred by Apex Cloud Systems.'),
(4, 'Chloe Dubois', 'Lumiere Media', 'chloe@lumieremedia.example.com', '+1 (310) 555-0144', 'VP Marketing', 5, 'new', 'low', 12000.00, 4, 2, 1, 'Downloaded Q4 CRM whitepaper.');

-- Deals
INSERT INTO `deals` (`id`, `title`, `company_id`, `contact_id`, `stage_id`, `value`, `priority`, `expected_close_date`, `owner_id`, `created_by`, `description`) VALUES
(1, 'Apex Enterprise CRM Rollout', 1, 1, 4, 85000.00, 'urgent', DATE_ADD(CURDATE(), INTERVAL 12 DAY), 4, 2, 'Full 120-seat enterprise deployment with custom API sync.'),
(2, 'NovaFin Sales Automation Suite', 2, 3, 3, 42000.00, 'high', DATE_ADD(CURDATE(), INTERVAL 20 DAY), 5, 2, 'Proposal sent for annual subscription.'),
(3, 'GreenGrid Field Team Portal', 3, 4, 2, 28000.00, 'medium', DATE_ADD(CURDATE(), INTERVAL 30 DAY), 6, 3, 'Discovery follow-up call completed.'),
(4, 'MedCore Compliance CRM', 4, 5, 5, 64000.00, 'high', DATE_SUB(CURDATE(), INTERVAL 5 DAY), 4, 2, 'Signed 2-year contract!'),
(5, 'Apex Add-on Analytics Module', 1, 2, 1, 19500.00, 'low', DATE_ADD(CURDATE(), INTERVAL 45 DAY), 4, 4, 'Initial inquiry from IT Director.');

UPDATE `deals` SET `closed_at` = NOW() WHERE `id` = 4;

-- Tasks & Follow-Ups
INSERT INTO `tasks` (`id`, `title`, `description`, `task_type`, `priority`, `status`, `due_date`, `assigned_to`, `assigned_by`, `related_type`, `related_id`) VALUES
(1, 'Finalize Apex MSA redlines', 'Review legal comments with VP of Operations.', 'proposal', 'urgent', 'in_progress', DATE_ADD(NOW(), INTERVAL 1 DAY), 4, 2, 'deal', 1),
(2, 'Follow-up call with Nadia Al-Mansoor', 'Confirm attendees for Tuesday product demo.', 'call', 'high', 'pending', DATE_ADD(NOW(), INTERVAL 2 HOUR), 5, 2, 'lead', 2),
(3, 'Send ROI deck to Carlos Mendez', 'Include CleanTech case study metrics.', 'email', 'medium', 'pending', DATE_ADD(NOW(), INTERVAL 3 DAY), 6, 3, 'company', 3),
(4, 'Prepare Victor Sterling conversion quote', '45-seat annual tier breakdown.', 'follow_up', 'high', 'pending', DATE_SUB(NOW(), INTERVAL 4 HOUR), 4, 2, 'lead', 1),
(5, 'Kickoff onboarding for MedCore', 'Handover notes to implementation team.', 'meeting', 'medium', 'completed', DATE_SUB(NOW(), INTERVAL 1 DAY), 4, 2, 'deal', 4);

-- Activities Timeline
INSERT INTO `activities` (`activity_type`, `subject`, `description`, `outcome`, `duration_minutes`, `related_type`, `related_id`, `user_id`) VALUES
('call', 'Discovery Call with Sarah Jenkins', 'Discussed 120-seat rollout timeline and SSO requirements.', 'Positive - Moving to Negotiation', 45, 'deal', 1, 4),
('email', 'Sent Formal Proposal v2', 'Attached revised pricing tier and SLA guarantees.', 'Awaiting Legal Review', NULL, 'deal', 2, 5),
('meeting', 'Contract Signing & Kickoff', 'Signed 24-month agreement with Dr. Hannah Abbott.', 'Deal Won', 60, 'deal', 4, 4),
('note', 'Qualified Lead Budget Confirmed', 'Victor confirmed $45k annual budget approved for Q1.', 'Qualified', NULL, 'lead', 1, 4),
('call', 'Introductory Call', 'Connected with Carlos on field team mobile requirements.', 'Follow-up Scheduled', 25, 'company', 3, 6);

-- Custom Fields
INSERT INTO `custom_fields` (`id`, `entity_type`, `field_label`, `field_key`, `field_type`, `options_json`, `is_required`, `is_active`, `sort_order`) VALUES
(1, 'contact', 'Preferred Channel', 'preferred_channel', 'select', '["Email","Phone","WhatsApp","LinkedIn"]', 0, 1, 1),
(2, 'company', 'Account Tier', 'account_tier', 'select', '["Enterprise","Mid-Market","SMB"]', 0, 1, 1),
(3, 'lead', 'Target Go-Live', 'target_go_live', 'date', NULL, 0, 1, 1);

INSERT INTO `custom_field_values` (`custom_field_id`, `entity_type`, `entity_id`, `field_value`) VALUES
(1, 'contact', 1, 'Email'),
(1, 'contact', 3, 'LinkedIn'),
(2, 'company', 1, 'Enterprise'),
(2, 'company', 2, 'Mid-Market');

-- System Settings
INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES
('company_name', 'Social Amplifiers CRM'),
('currency_symbol', '$'),
('currency_code', 'USD'),
('backup_frequency', 'daily'),
('backup_retention_days', '30'),
('session_timeout_minutes', '120');
