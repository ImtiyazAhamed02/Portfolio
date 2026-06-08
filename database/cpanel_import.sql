-- ============================================================
--  Luxora Portfolio Database Schema
--  cPanel-compatible import (NO CREATE DATABASE / USE statements)
--  Owner: Imtiyaz Ahamed | MySQL 8.x | utf8mb4
--
--  HOW TO IMPORT:
--  1. Create the database in cPanel → MySQL Databases first
--  2. Open phpMyAdmin → click your database NAME in the left panel
--  3. Click Import tab → choose this file → click Go
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:30";

-- ─── admin_users ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(60) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `email`         VARCHAR(120) NOT NULL,
  `full_name`     VARCHAR(120) DEFAULT 'Imtiyaz Ahamed',
  `avatar`        VARCHAR(255) DEFAULT NULL,
  `is_active`     TINYINT(1) NOT NULL DEFAULT 1,
  `last_login`    DATETIME DEFAULT NULL,
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin login: imtiyazahamed / password
-- CHANGE THIS PASSWORD immediately after first login (Admin → Settings)
INSERT INTO `admin_users` (`username`, `password_hash`, `email`, `full_name`) VALUES
('imtiyazahamed', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'imtiyaz@email.com', 'Imtiyaz Ahamed');

-- ─── profile ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `profile` (
  `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`              VARCHAR(120) NOT NULL DEFAULT 'Imtiyaz Ahamed',
  `tagline`           VARCHAR(255) DEFAULT 'Full Stack Developer & Creative Technologist',
  `typed_roles`       TEXT COMMENT 'JSON array of roles for Typed.js',
  `bio_short`         TEXT COMMENT 'Hero section bio',
  `bio_long`          LONGTEXT COMMENT 'About page full bio',
  `email`             VARCHAR(120) DEFAULT NULL,
  `phone`             VARCHAR(30) DEFAULT NULL,
  `location`          VARCHAR(120) DEFAULT 'Chennai, Tamil Nadu, India',
  `avatar`            VARCHAR(255) DEFAULT NULL,
  `resume`            VARCHAR(255) DEFAULT NULL,
  `github_url`        VARCHAR(255) DEFAULT NULL,
  `linkedin_url`      VARCHAR(255) DEFAULT NULL,
  `twitter_url`       VARCHAR(255) DEFAULT NULL,
  `instagram_url`     VARCHAR(255) DEFAULT NULL,
  `youtube_url`       VARCHAR(255) DEFAULT NULL,
  `experience_years`  TINYINT UNSIGNED DEFAULT 3,
  `projects_count`    SMALLINT UNSIGNED DEFAULT 50,
  `clients_count`     SMALLINT UNSIGNED DEFAULT 30,
  `meta_title`        VARCHAR(255) DEFAULT NULL,
  `meta_description`  TEXT DEFAULT NULL,
  `meta_keywords`     TEXT DEFAULT NULL,
  `updated_at`        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `profile` (`name`, `tagline`, `typed_roles`, `bio_short`, `bio_long`, `email`, `location`, `experience_years`, `projects_count`, `clients_count`, `meta_title`, `meta_description`) VALUES
(
  'Imtiyaz Ahamed',
  'Full Stack Developer & Creative Technologist',
  '["Full Stack Developer","UI/UX Designer","Creative Technologist","PHP Expert","React Developer"]',
  'I craft stunning digital experiences that merge elegant design with powerful functionality. Let\'s build something extraordinary together.',
  '<p>Hi there! I\'m <strong>Imtiyaz Ahamed</strong>, a passionate Full Stack Developer based in Chennai, India. With over 3 years of professional experience, I specialize in building high-performance web applications, interactive UIs, and scalable backend systems.</p><p>My expertise spans across PHP, React, Node.js, MySQL, and modern frontend technologies. I am deeply passionate about creating products that not only look stunning but deliver exceptional user experiences.</p><p>When I\'m not coding, you can find me exploring cutting-edge tech, contributing to open-source projects, or mentoring upcoming developers.</p>',
  'imtiyaz@email.com',
  'Chennai, Tamil Nadu, India',
  3, 50, 30,
  'Imtiyaz Ahamed | Full Stack Developer & Creative Technologist',
  'Imtiyaz Ahamed is a Full Stack Developer specializing in PHP, React, and modern web technologies. Available for freelance projects and collaborations.'
);

-- ─── skills ──────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `skills` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(80) NOT NULL,
  `category`    ENUM('frontend','backend','database','tools','design','other') NOT NULL DEFAULT 'other',
  `level`       TINYINT UNSIGNED NOT NULL DEFAULT 80 COMMENT 'Percentage 0-100',
  `icon`        VARCHAR(255) DEFAULT NULL COMMENT 'Devicon class or FontAwesome class',
  `color`       VARCHAR(20) DEFAULT '#6C63FF',
  `sort_order`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `status`      TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `skills` (`name`, `category`, `level`, `icon`, `color`, `sort_order`) VALUES
('HTML5',      'frontend',  95, 'devicon-html5-plain',       '#e34f26', 1),
('CSS3',       'frontend',  90, 'devicon-css3-plain',        '#1572b6', 2),
('JavaScript', 'frontend',  88, 'devicon-javascript-plain',  '#f7df1e', 3),
('React.js',   'frontend',  82, 'devicon-react-original',    '#61dafb', 4),
('Vue.js',     'frontend',  75, 'devicon-vuejs-plain',       '#4fc08d', 5),
('Three.js',   'frontend',  70, 'devicon-threejs-original',  '#ffffff', 6),
('PHP 8',      'backend',   92, 'devicon-php-plain',         '#777bb4', 7),
('Node.js',    'backend',   78, 'devicon-nodejs-plain',      '#339933', 8),
('Laravel',    'backend',   80, 'devicon-laravel-plain',     '#ff2d20', 9),
('Python',     'backend',   70, 'devicon-python-plain',      '#3776ab', 10),
('MySQL',      'database',  88, 'devicon-mysql-plain',       '#4479a1', 11),
('PostgreSQL', 'database',  72, 'devicon-postgresql-plain',  '#336791', 12),
('MongoDB',    'database',  68, 'devicon-mongodb-plain',     '#47a248', 13),
('Redis',      'database',  65, 'devicon-redis-plain',       '#dc382d', 14),
('Git',        'tools',     90, 'devicon-git-plain',         '#f05032', 15),
('Docker',     'tools',     68, 'devicon-docker-plain',      '#2496ed', 16),
('Linux',      'tools',     75, 'devicon-linux-plain',       '#fcc624', 17),
('Figma',      'design',    80, 'devicon-figma-plain',       '#f24e1e', 18),
('Photoshop',  'design',    72, 'devicon-photoshop-plain',   '#31a8ff', 19);

-- ─── services ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `services` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`          VARCHAR(120) NOT NULL,
  `description`    TEXT NOT NULL,
  `features`       TEXT COMMENT 'JSON array of features',
  `icon`           VARCHAR(100) DEFAULT 'fas fa-code',
  `price_label`    VARCHAR(60) DEFAULT NULL,
  `color_gradient` VARCHAR(255) DEFAULT 'linear-gradient(135deg,#6C63FF,#a855f7)',
  `sort_order`     SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `status`         TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`title`, `description`, `features`, `icon`, `price_label`, `color_gradient`, `sort_order`) VALUES
('Web Development',           'Building fast, scalable, and secure web applications tailored to your business needs.',         '["Custom PHP/Laravel Development","React & Vue.js Frontends","RESTful API Development","Database Design & Optimization","cPanel / VPS Deployment"]',      'fas fa-laptop-code',   'Starting at $500',  'linear-gradient(135deg,#6C63FF,#a855f7)', 1),
('UI/UX Design',              'Crafting stunning, user-centered designs that convert visitors into clients.',                  '["Wireframing & Prototyping","Figma Design Systems","Glassmorphism & Modern UI","Mobile-First Responsive Design","Interactive Animations"]',           'fas fa-palette',       'Starting at $300',  'linear-gradient(135deg,#f093fb,#f5576c)', 2),
('Full Stack Solutions',      'End-to-end development from design to deployment, all under one roof.',                        '["Requirement Analysis","Architecture Planning","Frontend + Backend Development","Testing & Quality Assurance","Post-Launch Support"]',               'fas fa-layer-group',   'Starting at $1000', 'linear-gradient(135deg,#4facfe,#00f2fe)', 3),
('API Integration',           'Connecting your app with third-party services and building robust APIs.',                      '["REST & GraphQL APIs","Payment Gateway Integration","Social Media APIs","CRM & ERP Integrations","API Documentation"]',                            'fas fa-plug',          'Starting at $200',  'linear-gradient(135deg,#43e97b,#38f9d7)', 4),
('Performance Optimization',  'Supercharging your existing website for speed, SEO, and user experience.',                     '["Core Web Vitals Optimization","Database Query Tuning","Caching Implementation","Image & Asset Optimization","SEO Technical Audit"]',               'fas fa-rocket',        'Starting at $150',  'linear-gradient(135deg,#fa709a,#fee140)', 5),
('Consultation & Mentoring',  'Expert guidance for your tech decisions and career growth.',                                   '["Technical Architecture Review","Code Review & Refactoring","1-on-1 Mentoring Sessions","Technology Stack Selection","Interview Preparation"]',       'fas fa-user-graduate', '$80/hour',           'linear-gradient(135deg,#a18cd1,#fbc2eb)', 6);

-- ─── projects ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `projects` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(150) NOT NULL,
  `slug`         VARCHAR(150) NOT NULL UNIQUE,
  `description`  TEXT NOT NULL,
  `long_desc`    LONGTEXT DEFAULT NULL,
  `category`     VARCHAR(60) DEFAULT 'web',
  `tech_stack`   TEXT COMMENT 'JSON array of technologies',
  `image`        VARCHAR(255) DEFAULT NULL,
  `demo_url`     VARCHAR(255) DEFAULT NULL,
  `github_url`   VARCHAR(255) DEFAULT NULL,
  `featured`     TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order`   SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `status`       TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` (`title`, `slug`, `description`, `category`, `tech_stack`, `featured`, `sort_order`) VALUES
('Luxora Fashion Platform',   'luxora-fashion',        'A high-fashion e-commerce platform with editorial aesthetics, real-time cart, order management, and admin panel.',                             'ecommerce', '["PHP","MySQL","JavaScript","CSS3","GSAP"]',                  1, 1),
('Instagram Downloader',      'instagram-downloader',  'A premium Instagram media downloader with yt-dlp backend, parallax animations, and download history gallery.',                               'tool',      '["Node.js","PHP","HTML5","CSS3","yt-dlp"]',                   1, 2),
('Namma Ooru App',            'namma-ooru',            'A local services discovery platform built with React, featuring glassmorphism design and smooth animations.',                                 'web',       '["React","Node.js","MySQL","GSAP","Tailwind"]',               1, 3),
('Portfolio Website',         'portfolio-website',     'A world-class personal portfolio with Three.js 3D animations, PHP backend, and full admin panel.',                                           'portfolio', '["PHP","MySQL","Three.js","GSAP","CSS3"]',                    1, 4),
('Restaurant Booking System', 'restaurant-booking',    'A complete restaurant management system with table booking, menu management, and real-time notifications.',                                  'web',       '["PHP","MySQL","jQuery","Bootstrap","PHPMailer"]',            0, 5),
('Real-time Chat App',        'realtime-chat',         'A WebSocket-powered real-time chat application with rooms, file sharing, and emoji support.',                                                'app',       '["Node.js","Socket.io","MongoDB","React","CSS3"]',            0, 6);

-- ─── contacts ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `contacts` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `email`      VARCHAR(120) NOT NULL,
  `subject`    VARCHAR(255) NOT NULL,
  `message`    TEXT NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `is_read`    TINYINT(1) NOT NULL DEFAULT 0,
  `is_replied` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── hire_requests ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `hire_requests` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(120) NOT NULL,
  `email`        VARCHAR(120) NOT NULL,
  `company`      VARCHAR(120) DEFAULT NULL,
  `phone`        VARCHAR(30) DEFAULT NULL,
  `project_type` VARCHAR(80) DEFAULT NULL,
  `budget`       VARCHAR(60) DEFAULT NULL,
  `timeline`     VARCHAR(60) DEFAULT NULL,
  `description`  TEXT NOT NULL,
  `status`       ENUM('new','reviewing','in_progress','completed','rejected') NOT NULL DEFAULT 'new',
  `ip_address`   VARCHAR(45) DEFAULT NULL,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── testimonials ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `position`   VARCHAR(120) DEFAULT NULL,
  `company`    VARCHAR(120) DEFAULT NULL,
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `content`    TEXT NOT NULL,
  `rating`     TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `status`     TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`name`, `position`, `company`, `content`, `rating`, `sort_order`) VALUES
('Sarah Johnson',   'CEO',             'TechStartup Inc',       'Imtiyaz delivered an outstanding e-commerce platform that exceeded all our expectations. His attention to detail and technical expertise are truly impressive. Highly recommended!',                                              5, 1),
('Ahmed Al-Rashid', 'Product Manager', 'Digital Solutions Co',  'Working with Imtiyaz was a fantastic experience. He transformed our vision into a stunning, high-performance web application on time and within budget.',                                                                       5, 2),
('Priya Sharma',    'Founder',         'CreativeLab Studio',    'Imtiyaz is not just a developer—he is a creative problem solver. The portfolio website he built for us significantly increased our client inquiries. 10/10!',                                                                    5, 3),
('Michael Chen',    'CTO',             'CloudBase Systems',     'Exceptional technical skills combined with great communication. Imtiyaz built our API-heavy dashboard app with clean, maintainable code. We will definitely work together again.',                                                5, 4);

-- ─── site_settings ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key`        VARCHAR(80) NOT NULL UNIQUE,
  `value`      LONGTEXT DEFAULT NULL,
  `type`       ENUM('text','textarea','boolean','json') NOT NULL DEFAULT 'text',
  `label`      VARCHAR(120) DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`key`, `value`, `type`, `label`) VALUES
('maintenance_mode',      '0',                                         'boolean',  'Maintenance Mode'),
('google_analytics_id',   '',                                          'text',     'Google Analytics ID'),
('google_maps_embed',     '',                                          'textarea', 'Google Maps Embed URL'),
('recaptcha_site_key',    '',                                          'text',     'reCAPTCHA Site Key'),
('recaptcha_secret_key',  '',                                          'text',     'reCAPTCHA Secret Key'),
('footer_text',           '© 2025 Imtiyaz Ahamed. All rights reserved.', 'text', 'Footer Text'),
('whatsapp_number',       '',                                          'text',     'WhatsApp Number'),
('availability_status',   '1',                                         'boolean',  'Available for Hire'),
('open_graph_image',      '',                                          'text',     'Open Graph Default Image');

COMMIT;
