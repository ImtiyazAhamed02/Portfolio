# 🚀 Luxora Portfolio — Deployment Guide
**Owner:** Imtiyaz Ahamed | **Stack:** PHP 8 + MySQL 8 + Three.js + GSAP

---

## ✅ Pre-Deployment Checklist

- [ ] PHP 8.0+ available on hosting
- [ ] MySQL 8.x database created
- [ ] SMTP email credentials ready (Gmail App Password recommended)
- [ ] SSL certificate active on domain
- [ ] Composer installed (for PHPMailer)

---

## 📁 Step 1 — Install PHPMailer

Run this in your project root (requires Composer):

```bash
composer install
```

Or manually download PHPMailer and place in `lib/PHPMailer/src/`:
- `Exception.php`
- `PHPMailer.php`
- `SMTP.php`

---

## 🗄️ Step 2 — Create Database

1. Log in to **cPanel → MySQL Databases**
2. Create database: `portfolio_db`
3. Create MySQL user with full privileges on `portfolio_db`
4. **Import SQL** via cPanel → phpMyAdmin:
   - Select `portfolio_db` database
   - Click **Import** → Choose `database/portfolio_db.sql`
   - Click **Go**

---

## ⚙️ Step 3 — Configure `config.php`

Edit `config.php` with your live credentials:

```php
define('APP_ENV', 'production');
define('BASE_URL', 'https://yourdomain.com');   // ← Your domain

define('DB_HOST', 'localhost');
define('DB_NAME', 'yourprefix_portfolio_db');   // ← cPanel DB name
define('DB_USER', 'yourprefix_dbuser');         // ← cPanel DB user
define('DB_PASS', 'your_db_password');

define('SMTP_HOST',      'smtp.gmail.com');
define('SMTP_PORT',      587);
define('SMTP_USER',      'your@gmail.com');
define('SMTP_PASS',      'your_app_password'); // ← Gmail App Password (not regular password)
define('SMTP_FROM_NAME', 'Imtiyaz Ahamed Portfolio');
define('SMTP_FROM_EMAIL','your@gmail.com');
define('ADMIN_EMAIL',    'your@gmail.com');
```

---

## 📤 Step 4 — Upload Files

Upload **all files** to `public_html/` via:
- cPanel **File Manager**, or
- **FTP** client (FileZilla)

```
public_html/
  ├── index.php
  ├── about.php
  ├── skills.php
  ├── services.php
  ├── projects.php
  ├── contact.php
  ├── hire.php
  ├── config.php        ← Edit THIS first
  ├── .htaccess
  ├── composer.json
  ├── vendor/           ← After running composer install
  ├── assets/
  ├── includes/
  ├── uploads/
  ├── database/
  └── admin/
```

---

## 🔒 Step 5 — Fix Permissions

In cPanel **File Manager** or via SSH:

```bash
chmod 755 uploads/
chmod 755 uploads/profile/
chmod 755 uploads/projects/
chmod 755 uploads/resume/
chmod 644 config.php
chmod 644 .htaccess
```

---

## 🔧 Step 6 — Update .htaccess

Open `.htaccess` and:

1. **Enable HTTPS redirect** — uncomment these lines:
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

2. **Update RewriteBase** — if deployed in root domain:
```apache
RewriteBase /
```
If in subfolder (e.g. `/portfolio/`):
```apache
RewriteBase /portfolio/
```

---

## 🔑 Step 7 — Admin Login

Visit: `https://yourdomain.com/admin/login.php`

**Default credentials:**
```
Username: imtiyazahamed
Password: password
```

> ⚠️ **IMPORTANT**: Change the password immediately after first login!
> Go to **Admin → Settings → Change Password**

---

## 📧 Gmail SMTP Setup

1. Enable **2-Factor Authentication** on your Gmail account
2. Go to **Google Account → Security → App Passwords**
3. Create App Password for "Mail" + "Other device"
4. Use that 16-character password as `SMTP_PASS` in `config.php`

---

## 🌐 Step 8 — Final Verification

Test all these after deployment:

- [ ] `https://yourdomain.com` — Hero page loads
- [ ] `https://yourdomain.com/about.php` — About page works
- [ ] `https://yourdomain.com/skills.php` — Skills page works
- [ ] `https://yourdomain.com/contact.php` — Contact form submits
- [ ] `https://yourdomain.com/hire.php` — Hire form submits
- [ ] `https://yourdomain.com/admin/login.php` — Admin login works
- [ ] Admin → Settings → Test SMTP email works
- [ ] Admin → Profile → Upload avatar image
- [ ] Dark/Light theme toggle works
- [ ] Three.js animations load on Hero page
- [ ] Mobile hamburger menu works

---

## 🔐 Security After Deployment

- [ ] Change default admin password
- [ ] Set `APP_ENV = 'production'` in config.php
- [ ] SSL certificate is active (green padlock)
- [ ] Remove `database/` folder (or protect with .htaccess)
- [ ] Test that `/includes/` returns 403 Forbidden
- [ ] Test that `/uploads/` direct access returns 403

---

## 🛠️ Troubleshooting

| Error | Solution |
|-------|---------|
| Blank white page | Check PHP error log; enable `display_errors` temporarily |
| DB connection failed | Verify `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` in config.php |
| Images not uploading | Check `uploads/` folder permissions (chmod 755) |
| Email not sending | Verify SMTP settings; test with Gmail App Password |
| 500 Internal Server Error | Check `.htaccess` — some hosts need `Options -Indexes` removed |
| Admin login loop | Clear browser cookies; verify session configuration |
| Three.js not loading | Check browser console; verify CDN access |

---

## 🎯 Admin Panel Features

| Module | URL |
|--------|-----|
| Dashboard | `/admin/` |
| Profile | `/admin/profile.php` |
| Projects | `/admin/projects.php` |
| Skills | `/admin/skills.php` |
| Services | `/admin/services.php` |
| Testimonials | `/admin/testimonials.php` |
| Contacts | `/admin/contacts.php` |
| Hire Requests | `/admin/hire.php` |
| Settings | `/admin/settings.php` |

---

**Built with ❤️ by Antigravity AI** | Version 1.0.0
