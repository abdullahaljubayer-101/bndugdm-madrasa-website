# 🕌 Madrasa Website & Admin Panel (BNDUGDM)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Language](https://img.shields.io/badge/UI-বাংলা-006A4E?style=flat-square)

A complete website with an admin panel for **ভৈরব নগর দারুল উলুম বালিকা দাখিল মাদ্রাসা**, built with **PHP, MySQL and Bootstrap**. The whole interface is in **Bangla**. 🇧🇩

> 🔁 This is the same system I built for another madrasa, [kamfm-madrasa-website](https://github.com/abdullahaljubayer-101/kamfm-madrasa-website), set up for this institution with its own branding and class list.

The public site gives students, parents and visitors everything about the institution in one place: notices, events, results, routines, teachers and admission info. Staff can update all of it from the admin panel without touching any code.

---

## ✨ Features

### 🌐 Public website
- 🏠 Home page with notices, events and quick links
- 📢 **Notice board** and **events**, each with a details page
- 📊 **Results** and **class routines**
- 👩‍🏫 **Teachers**, **managing committee** and **officers & staff**
- 🎓 **Student count** per class, from Class 1 to Class 10, plus a total
- 📝 **Admission information**
- 🖼️ **Gallery**
- ℹ️ About the madrasa, other information and a contact page

### 🔐 Admin panel (`admin/`)
- Login with phone number and password (checked against the database)
- Session-protected dashboard
- Manage **basic information**, **notices**, **student data**, **administration** (teachers, management, officers), **routines**, **results**, **admissions** and the **gallery**

## 🛠️ Tech stack

| Area | Tools |
| ---- | ----- |
| Backend | PHP (no framework), MySQL via `mysqli` |
| Frontend | HTML, CSS, Bootstrap 5.3 |
| Email | PHPMailer (Gmail SMTP) |
| Config | `.env` file, loaded by a tiny `env.php` helper (no Composer needed) |

## 🚀 Getting started

1. Clone the repo into your web server's root (XAMPP, MAMP or shared hosting):

   ```bash
   git clone https://github.com/abdullahaljubayer-101/bndugdm-madrasa-website.git
   ```

2. Create your `.env` from the example and fill in your own values:

   ```bash
   cp .env.example .env
   ```

   ```env
   DB_HOST=localhost
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password
   DB_DATABASE=your_db_name

   MAIL_USERNAME=you@gmail.com
   MAIL_PASSWORD=your_gmail_app_password
   MAIL_TO=recipient@example.com
   ```

3. Create the MySQL database and tables the pages expect. *(The SQL schema isn't in the repo yet.)*

4. Open `index.php` in your browser for the public site, or `admin/index.php` for the admin panel.

> 🔒 `.env` is git-ignored, and the included `.htaccess` blocks web access to `.env` and `error_log` on Apache servers.

> 🌍 The admin pages currently redirect to the production domain (`admin.bndugdm.edu.bd`). Change those URLs if you run it locally.

## 📁 Project structure

```text
bndugdm-madrasa-website/
├── index.php              # Home page
├── notice.php, event.php, result.php, routine.php, gallery.php, ...
├── DB.php                 # MySQL connection (reads credentials from .env)
├── env.php                # Minimal .env loader
├── t_mail.php             # Test email sender (PHPMailer)
├── admin/                 # Admin panel
├── res/                   # CSS, logo and icons
├── PHPMailer/             # Bundled PHPMailer library
├── .env.example
└── .htaccess
```

---

Made by **Abdullah Al Jubayer** · [GitHub](https://github.com/abdullahaljubayer-101) · [Portfolio](https://abdullahaljubayer.com)
