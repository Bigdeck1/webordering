# 🍚 Pastil-an — Filipino Comfort Food Website

A premium, full-stack restaurant web application for **Pastil-an**, serving authentic Filipino chicken pastil and more. Refactorized from a static site into a dynamic **PHP & MySQL** platform with a modern Glassmorphism design.

![Status](https://img.shields.io/badge/status-active-brightgreen) ![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white) ![CSS](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white) ![JS](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)

---

## ✨ Features

### Customer Experience
- **Dynamic Menu** — Browse items fetched in real-time from the database with integrated filtering.
- **Secure Authentication** — Real user registration and login with encrypted password storage.
- **Persistent Cart** — Professional add-to-cart experience with real-time total calculation.
- **Ordering System** — Integrated checkout process with database persistence and status tracking.
- **Premium UI** — Modern Glassmorphism components, scroll-triggered animations, and refined typography.

### Administrative Dashboard
- **Menu Management** — Full CRUD (Create, Read, Update, Delete) capability for restaurant offerings.
- **Order Tracking** — Live order feed with the ability to update statuses (Pending, Preparing, Completed).
- **Business Analytics** — High-level reports on revenue, customer count, and best-selling items.
- **User Management** — View and monitor the latest customer registrations.

---

## 📁 Project Structure

```
WEBDEV2-PROJECT/
├── admin/                  # Secure administrative pages
│   ├── header.php          # Admin dashboard header & navigation
│   ├── menu.php            # Menu item management (CRUD)
│   ├── orders.php          # Live order management
│   └── reports.php         # Analytics and customer reports
├── api/                    # Backend endpoints
│   └── place_order.php     # Order processing logic
├── assets/                 # Shared assets
│   ├── css/                # Refined global and page-specific styles
│   ├── js/                 # Unified scripts for animations and cart
│   └── images/             # Optimized food photography
├── includes/               # Reusable PHP modules
│   ├── db.php              # Secure PDO database connection
│   ├── functions.php       # Global helpers & auth guarding
│   ├── header.php          # Public site navigation
│   └── footer.php          # Site-wide footer & JS includes
├── index.php               # Refined landing page
├── menu.php                # Database-driven menu & cart
├── login.php               # Secure authentication
├── register.php            # User registration
├── order-confirm.php       # Dynamic post-checkout receipt
├── database.sql            # MySQL schema & seed data
└── README.md
```

---

## 🚀 Getting Started

1. **Prerequisites**: Ensure you have a local server environment installed (XAMPP, WAMP, or MAMP).
2. **Database Setup**:
   - Create a database named `pastilan_db` in your local MySQL environment.
   - Import the `database.sql` file located in the root directory.
3. **Configuration**: 
   - Verify database credentials in `includes/db.php` match your local setup.
4. **Launch**:
   - Move the project folder to `htdocs` or your server's root.
   - Navigate to `http://localhost/WEBDEV2-PROJECT-main/index.php`.

---

## 🔑 Administrative Access

To access the management dashboard, login with the following credentials:

- **Email**: `admin@pastilan.com`
- **Password**: `admin123`

---

## 🛠️ Tech Stack

- **PHP 8.0+** — Server-side logic and session management.
- **MySQL / PDO** — Relational database for items, users, and orders.
- **CSS3 / Vanilla** — Custom properties, Glassmorphism, and responsive layouts.
- **JavaScript (ES6+)** — Asynchronous AJAX calls, DOM manipulation, and animations.
- **Google Fonts** — *Inter* for readability and *Playfair Display* for branding.

---

## 📄 License

© 2026 Pastil-an. All rights reserved. Refactorized for modern web standards.
