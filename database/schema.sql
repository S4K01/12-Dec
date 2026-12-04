-- ============================================================================
-- 12/DEC Project 2 v2 — Pure Localhost Stage Studio Schema (Zero Security Overhead)
-- 13 InnoDB Content, Stage Production, Motion & Sync Tables (utf8mb4)
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `site_settings` (
    `setting_key` VARCHAR(100) NOT NULL PRIMARY KEY,
    `setting_value` MEDIUMTEXT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `departments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(24) NOT NULL UNIQUE,
    `name_ar` VARCHAR(160) NOT NULL,
    `name_en` VARCHAR(160) NOT NULL,
    `head_name_ar` VARCHAR(160) NOT NULL DEFAULT '',
    `head_name_en` VARCHAR(160) NOT NULL DEFAULT '',
    `accent_color` VARCHAR(16) NOT NULL DEFAULT '#D4AF37',
    `icon_key` VARCHAR(48) NOT NULL DEFAULT 'ico-layers',
    `display_order` INT NOT NULL DEFAULT 1,
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `graduates` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `display_order` INT NOT NULL DEFAULT 1,
    `stage_number` VARCHAR(24) NOT NULL DEFAULT '',
    `full_name_ar` VARCHAR(180) NOT NULL,
    `full_name_en` VARCHAR(180) NOT NULL DEFAULT '',
    `nickname_ar` VARCHAR(100) NOT NULL DEFAULT '',
    `nickname_en` VARCHAR(100) NOT NULL DEFAULT '',
    `department_code` VARCHAR(24) NOT NULL DEFAULT 'MIS',
    `specialization_ar` VARCHAR(180) NOT NULL DEFAULT '',
    `specialization_en` VARCHAR(180) NOT NULL DEFAULT '',
    `gpa_value` DECIMAL(3,2) NULL DEFAULT NULL,
    `gpa_honors_ar` VARCHAR(140) NOT NULL DEFAULT '',
    `gpa_honors_en` VARCHAR(140) NOT NULL DEFAULT '',
    `project_title_ar` VARCHAR(220) NOT NULL DEFAULT '',
    `project_title_en` VARCHAR(220) NOT NULL DEFAULT '',
    `project_summary_ar` TEXT NULL,
    `project_summary_en` TEXT NULL,
    `tech_stack_json` JSON NULL,
    `quote_ar` TEXT NULL,
    `quote_en` TEXT NULL,
    `dedication_ar` VARCHAR(240) NOT NULL DEFAULT '',
    `dedication_en` VARCHAR(240) NOT NULL DEFAULT '',
    `achievements_json` JSON NULL,
    `custom_fields_json` JSON NULL,
    `photo_url` VARCHAR(255) NOT NULL DEFAULT '/assets/demo/grad_01.svg',
    `focal_x` TINYINT UNSIGNED NOT NULL DEFAULT 50,
    `focal_y` TINYINT UNSIGNED NOT NULL DEFAULT 30,
    `gallery_photos_json` JSON NULL,
    `is_valedictorian` TINYINT(1) NOT NULL DEFAULT 0,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
    `is_demo` TINYINT(1) NOT NULL DEFAULT 0,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_grad_order` (`is_visible`, `display_order`),
    INDEX `idx_grad_dept` (`department_code`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `section2_blocks` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `block_key` VARCHAR(64) NOT NULL UNIQUE,
    `block_type` VARCHAR(48) NOT NULL,
    `title_ar` VARCHAR(160) NOT NULL DEFAULT '',
    `title_en` VARCHAR(160) NOT NULL DEFAULT '',
    `display_order` INT NOT NULL DEFAULT 1,
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
    `animation_preset` VARCHAR(64) NOT NULL DEFAULT 'monolith_rise',
    `span_cols` TINYINT UNSIGNED NOT NULL DEFAULT 2,
    `config_json` JSON NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `section2_custom_fields` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `field_key` VARCHAR(64) NOT NULL UNIQUE,
    `label_ar` VARCHAR(140) NOT NULL,
    `label_en` VARCHAR(140) NOT NULL,
    `field_type` VARCHAR(24) NOT NULL DEFAULT 'text',
    `display_order` INT NOT NULL DEFAULT 1,
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faculty_members` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `display_order` INT NOT NULL DEFAULT 1,
    `full_name_ar` VARCHAR(180) NOT NULL,
    `full_name_en` VARCHAR(180) NOT NULL DEFAULT '',
    `academic_title_ar` VARCHAR(150) NOT NULL DEFAULT '',
    `academic_title_en` VARCHAR(150) NOT NULL DEFAULT '',
    `department_ar` VARCHAR(160) NOT NULL DEFAULT '',
    `department_en` VARCHAR(160) NOT NULL DEFAULT '',
    `role_ar` VARCHAR(140) NOT NULL DEFAULT '',
    `role_en` VARCHAR(140) NOT NULL DEFAULT '',
    `message_ar` TEXT NULL,
    `message_en` TEXT NULL,
    `photo_url` VARCHAR(255) NOT NULL DEFAULT '/assets/demo/prof_01.svg',
    `focal_x` TINYINT UNSIGNED NOT NULL DEFAULT 50,
    `focal_y` TINYINT UNSIGNED NOT NULL DEFAULT 28,
    `is_dean_highlight` TINYINT(1) NOT NULL DEFAULT 0,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
    `is_demo` TINYINT(1) NOT NULL DEFAULT 0,
    INDEX `idx_fac_order` (`is_visible`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `career_horizons` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `display_order` INT NOT NULL DEFAULT 1,
    `slug` VARCHAR(64) NOT NULL UNIQUE,
    `icon_key` VARCHAR(48) NOT NULL DEFAULT 'ico-compass',
    `title_ar` VARCHAR(160) NOT NULL,
    `title_en` VARCHAR(160) NOT NULL,
    `subtitle_ar` VARCHAR(200) NOT NULL DEFAULT '',
    `subtitle_en` VARCHAR(200) NOT NULL DEFAULT '',
    `description_ar` TEXT NULL,
    `description_en` TEXT NULL,
    `market_outlook_ar` VARCHAR(160) NOT NULL DEFAULT '',
    `market_outlook_en` VARCHAR(160) NOT NULL DEFAULT '',
    `skills_json` JSON NULL,
    `certifications_json` JSON NULL,
    `roadmap_steps_json` JSON NULL,
    `cta_label_ar` VARCHAR(120) NOT NULL DEFAULT '',
    `cta_label_en` VARCHAR(120) NOT NULL DEFAULT '',
    `cta_url` VARCHAR(255) NOT NULL DEFAULT '#project-3-archive',
    `accent_color` VARCHAR(16) NOT NULL DEFAULT '#D4AF37',
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
    `is_demo` TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ceremony_timeline` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `display_order` INT NOT NULL DEFAULT 1,
    `time_slot` VARCHAR(40) NOT NULL DEFAULT '18:00',
    `duration_mins` INT UNSIGNED NOT NULL DEFAULT 15,
    `title_ar` VARCHAR(180) NOT NULL,
    `title_en` VARCHAR(180) NOT NULL,
    `speaker_ar` VARCHAR(160) NOT NULL DEFAULT '',
    `speaker_en` VARCHAR(160) NOT NULL DEFAULT '',
    `description_ar` VARCHAR(320) NOT NULL DEFAULT '',
    `description_en` VARCHAR(320) NOT NULL DEFAULT '',
    `stage_mode_hint` VARCHAR(32) NOT NULL DEFAULT 'standby',
    `status` VARCHAR(20) NOT NULL DEFAULT 'upcoming',
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `class_memories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `display_order` INT NOT NULL DEFAULT 1,
    `year_label` VARCHAR(32) NOT NULL DEFAULT '2026',
    `badge_ar` VARCHAR(100) NOT NULL DEFAULT '',
    `badge_en` VARCHAR(100) NOT NULL DEFAULT '',
    `title_ar` VARCHAR(180) NOT NULL,
    `title_en` VARCHAR(180) NOT NULL,
    `story_ar` TEXT NULL,
    `story_en` TEXT NULL,
    `photo_url` VARCHAR(255) NOT NULL DEFAULT '/assets/demo/grad_01.svg',
    `accent_color` VARCHAR(16) NOT NULL DEFAULT '#D4AF37',
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `stage_scenes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `scene_key` VARCHAR(48) NOT NULL UNIQUE,
    `name_ar` VARCHAR(140) NOT NULL,
    `name_en` VARCHAR(140) NOT NULL,
    `target_mode` VARCHAR(32) NOT NULL DEFAULT 'standby',
    `entrance_effect` VARCHAR(64) NOT NULL DEFAULT 'spotlight_zoom',
    `banner_ar` VARCHAR(220) NOT NULL DEFAULT '',
    `banner_en` VARCHAR(220) NOT NULL DEFAULT '',
    `ticker_ar` VARCHAR(240) NOT NULL DEFAULT '',
    `ticker_en` VARCHAR(240) NOT NULL DEFAULT '',
    `gold_particles` TINYINT(1) NOT NULL DEFAULT 1,
    `display_order` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `animation_configs` (
    `section_key` VARCHAR(64) NOT NULL PRIMARY KEY,
    `label_ar` VARCHAR(160) NOT NULL DEFAULT '',
    `label_en` VARCHAR(160) NOT NULL DEFAULT '',
    `preset_key` VARCHAR(64) NOT NULL DEFAULT 'monolith_rise',
    `duration_ms` INT UNSIGNED NOT NULL DEFAULT 750,
    `stagger_ms` INT UNSIGNED NOT NULL DEFAULT 60,
    `delay_ms` INT UNSIGNED NOT NULL DEFAULT 0,
    `intensity` DECIMAL(4,2) NOT NULL DEFAULT 1.00,
    `item_count` INT UNSIGNED NOT NULL DEFAULT 24,
    `easing` VARCHAR(48) NOT NULL DEFAULT 'power3.out',
    `enabled` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `stage_live_state` (
    `id` TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    `mode` VARCHAR(32) NOT NULL DEFAULT 'standby',
    `active_graduate_id` INT UNSIGNED NULL DEFAULT NULL,
    `active_order_index` INT NOT NULL DEFAULT 0,
    `reveal_step` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `entrance_effect` VARCHAR(64) NOT NULL DEFAULT 'spotlight_zoom',
    `banner_text_ar` VARCHAR(240) NOT NULL DEFAULT '',
    `banner_text_en` VARCHAR(240) NOT NULL DEFAULT '',
    `ticker_text_ar` VARCHAR(260) NOT NULL DEFAULT '',
    `ticker_text_en` VARCHAR(260) NOT NULL DEFAULT '',
    `show_ticker` TINYINT(1) NOT NULL DEFAULT 1,
    `show_standby_logo` TINYINT(1) NOT NULL DEFAULT 1,
    `particles_enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `celebration_burst_seq` INT UNSIGNED NOT NULL DEFAULT 0,
    `countdown_minutes` INT UNSIGNED NOT NULL DEFAULT 15,
    `palette_override` VARCHAR(40) NOT NULL DEFAULT '',
    `revision` INT UNSIGNED NOT NULL DEFAULT 1,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
