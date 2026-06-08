# 💎 Luxora Portfolio — Full Project Documentation
**Owner:** Imtiyaz Ahamed  
**Version:** 1.0.0  
**Stack:** PHP 8.x + MySQL 8.x + Three.js + GSAP

Luxora Portfolio is a world-class, production-ready, full-stack personal portfolio website designed for high-end creative professionals. It features a stunning glassmorphism UI, advanced 3D animations, and a powerful custom-built Admin Panel for complete content control.

---

## 🌟 Key Features

### 👤 User Panel (Public Website)
- **High-End UI:** Modern glassmorphism design with a dark/light theme engine.
- **3D Hero Section:** Interactive Three.js particle systems and animated typography.
- **Dynamic Content:** All bio data, projects, skills, and services are pulled from the database via an optimized PHP backend.
- **Interactive Elements:**
  - GSAP ScrollTrigger animations.
  - Interactive skill progress bars.
  - 3D CSS flip cards for services.
  - Filterable projects gallery with lightbox.
  - Animated timeline in the About section.
- **Conversion Focused:**
  - Secure Contact Form with CSRF protection and honeypot security.
  - Comprehensive "Hire Me" portal for service requests.
  - Auto-email notifications via PHPMailer.

### 🔐 Admin Panel (Private Dashboard)
- **Dashboard:** At-a-glance stats (Project count, Skill count, Message count) and interactive charts for contact trends.
- **Profile Management:** Edit bio (short/long), upload avatar and resume, manage social links and SEO meta tags.
- **Projects CRUD:** Manage portfolio items with categories, tech stacks, image uploads, and "Featured" status.
- **Skills CRUD:** Category-based skill management with proficiency levels (0-100%) and icon support.
- **Services CRUD:** Manage offerings with feature lists, icons, and pricing labels.
- **Testimonials CRUD:** Star ratings and client avatar management.
- **Contact & Hire Management:** View, read, and delete requests. Export all data to CSV for external lead tracking.
- **Site Settings:** Toggle maintenance mode, availability badge, update Google Analytics/Maps keys, and change admin password.

---

## 🛠️ Technical Stack

- **Backend:** PHP 8.x (Vanilla SQL with PDO for security).
- **Database:** MySQL 8.x.
- **Animations:** Three.js, GSAP (ScrollTrigger), tsParticles, Typed.js.
- **Styling:** Vanilla CSS3 + Custom Variable-based Theme Engine.
- **Email:** PHPMailer 6.x.
- **Security:** CSRF tokens, session-based auth, rate-limiting, output sanitization (XSS protection).

---

## 📂 Project Structure

```text
/
├── admin/               # Admin Panel modules (CMS)
│   ├── assets/          # Admin-specific CSS/JS
│   ├── includes/        # Shared Admin layout components
│   └── *.php            # CRUD page logic
├── assets/              # Public assets
│   ├── css/             # Design System (variables, main, anims, responsive)
│   ├── js/              # Theme, Particles, GSAP, Typed, Main logic
│   └── images/          # Static images & Favicon
├── database/            # SQL export files (Standard & cPanel specific)
├── includes/            # Core backend logic
│   ├── auth.php         # Authentication & Session security
│   ├── db.php           # PDO Singleton Connection
│   ├── helpers.php      # Security, Formatting & File helpers
│   └── mailer.php       # PHPMailer configuration wrapper
├── uploads/             # User-uploaded files (Profile, Projects, Resumes)
├── config.php           # Central Application Configuration (Auto-domain detection)
├── .htaccess            # URL routing and Security Headers
├── index.php            # Home / Hero Page
├── about.php            # About Bio / Timeline Page
├── skills.php           # Skills Categorization Page
├── services.php         # Services / Flip-cards Page
├── projects.php         # Project Gallery / Swiper Page
├── contact.php          # Contact Form Page
├── hire.php             # Hire Me Portal Page
└── DEPLOYMENT.md        # Detailed cPanel Deployment Guide
```

---

## 🚀 Installation & Setup

### 1. Local Environment (Development)
1. Clone/download the project to your local server (XAMPP/WAMP/MAMP).
2. Create a database named `portfolio_db` in phpMyAdmin.
3. Import `database/cpanel_import.sql`.
4. Run `composer install` to download PHPMailer (or ensure the `vendor` folder exists).
5. Open `config.php` and verify the `DB_USER` and `DB_PASS` (defaults are `root`/``).
6. Access the site via `http://localhost/folder-name`.

### 2. Production (cPanel Hosting)
Full step-by-step instructions are available in [DEPLOYMENT.md](file:///c:/Users/imthi/Desktop/portfolio-AntiG/DEPLOYMENT.md).
**Key Steps:**
- Use the `database/cpanel_import.sql` for phpMyAdmin.
- Update `config.php` with live DB and SMTP credentials.
- Ensure `uploads/` has **755** permissions.
- Uncomment HTTPS redirect in `.htaccess`.

---

## 🔒 Security Measures

- **Prepared Statements:** Prevents SQL Injection.
- **CSRF Tokens:** Protects all admin forms and public contact forms.
- **Rate Limiting:** Prevents brute-force attacks on the admin login.
- **Honeypot:** Blocks automated bot submissions on forms.
- **Session Hijacking Protection:** Uses secure cookie parameters (HttpOnly, SameSite).

---

## 📊 Database Schema

The system uses 9 core tables:
1. `admin_users`: Authentication credentials.
2. `profile`: Personal bio, socials, SEO settings.
3. `skills`: Technical stack with category filtering.
4. `services`: Professional offerings.
5. `projects`: Portfolio grid items and categories.
6. `contacts`: General contact history.
7. `hire_requests`: Lead generation for projects.
8. `testimonials`: Client feedback.
9. `site_settings`: Global configuration flags.

---

## 🔑 Default Credentials

- **Admin Login:** `yourdomain.com/admin/login.php`
- **Username:** `imtiyazahamed`
- **Password:** `password`
- *Note: Change immediately via Admin → Settings.*

---

*Built with passion by Antigravity for Imtiyaz Ahamed.*
