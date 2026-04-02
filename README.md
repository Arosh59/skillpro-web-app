# SkillPro Institute — Web Application

A multi-role training institute management system built with **PHP 8+**, **MySQL 8**, and **Vanilla CSS/JS**. The application serves three distinct user roles — Admin, Instructor, and Student — each with their own dashboard and feature set.

---

## ✨ Features

### Public
- Home page with hero section, featured courses, platform statistics, notices, and CTA
- Full course catalogue with live search and multi-filter (keyword, category, duration, instructor)
- Contact/inquiry form

### Admin Panel
- Dashboard KPIs (courses, students, instructors, enrollments, open inquiries)
- Full course CRUD (create, read, update, delete with confirmation)
- User management with role badges and self-delete prevention
- Inquiry management with status tracking (new → read → replied)
- Notice CRUD
- Class schedule CRUD

### Instructor Panel
- Dashboard with assigned-courses KPI, upcoming schedules, expertise area
- View assigned courses with live enrollment counts
- View class schedules with past/upcoming status indicators

### Student Portal
- Dashboard with enrollment summary (total, online, on-site mode breakdown)
- Browse and search all available courses with "already enrolled" detection
- Enroll in a course with mode selection (online / on-site)
- View all enrolled courses with enrollment date and mode

### Security
- CSRF tokens on every state-changing form
- PDO prepared statements (no raw SQL interpolation)
- bcrypt password hashing (cost 12)
- Session fixation prevention via `session_regenerate_id(true)` on login
- Input sanitisation with `htmlspecialchars()` / `strip_tags()` / `trim()`
- Generic auth error messages (prevents user enumeration)
- Role-based access control enforced server-side on every protected page

---

## 🛠 Tech Stack

| Layer        | Technology                                  |
|--------------|---------------------------------------------|
| Backend      | PHP 8.1+                                    |
| Database     | MySQL 8 (InnoDB, utf8mb4)                  |
| Frontend CSS | Vanilla CSS (Custom Properties, Grid, Flexbox, Animations) |
| Frontend JS  | Vanilla ES6+ (no frameworks)                |
| Icons        | Font Awesome 6.5 (CDN)                      |
| Fonts        | Google Fonts — Inter (CDN)                  |
| Server       | Apache (XAMPP recommended)                  |

---

## 📦 Setup Instructions

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + PHP 8+ + MySQL 8)
- Git (optional, for version control)

### 1 — Clone / Copy the Project

Place the project folder inside your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\skillpro-web-app\
```

### 2 — Import the Database

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open your browser and navigate to [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
3. Click **Import** → **Choose File** → select `database/skillpro_db.sql`.
4. Click **Go** to import all tables and sample data.

Alternatively, run via MySQL CLI:

```bash
mysql -u root -p < database/skillpro_db.sql
```

### 3 — Configure the Database Connection

Open `config/db.php` and update the credentials if needed:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'skillpro_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // change if your MySQL root has a password
```

### 4 — Browse the Application

Open your browser and go to:

```
http://localhost/skillpro-web-app/
```

---

## 🔑 Demo Credentials

| Role       | Email                     | Password      |
|------------|---------------------------|---------------|
| Admin      | admin@skillpro.com        | password123   |
| Instructor | sarah@skillpro.com        | password123   |
| Instructor | mike@skillpro.com         | password123   |
| Instructor | lisa@skillpro.com         | password123   |
| Student    | john@student.com          | password123   |
| Student    | emma@student.com          | password123   |
| Student    | alex@student.com          | password123   |

---

## 📁 Folder Structure

```
skillpro-web-app/
├── admin/                      # Admin panel pages
│   ├── partials/
│   │   ├── admin_header.php
│   │   └── admin_footer.php
│   ├── index.php               # Dashboard
│   ├── courses.php             # Course list + delete
│   ├── add_course.php          # Add course form
│   ├── edit_course.php         # Edit course form
│   ├── users.php               # User management
│   ├── inquiries.php           # Inquiry management
│   ├── notices.php             # Notice CRUD
│   └── schedules.php           # Schedule CRUD
│
├── assets/
│   ├── css/style.css           # Global stylesheet (~600 lines)
│   ├── js/main.js              # Global JS (~280 lines)
│   └── images/                 # (place banner/logo images here)
│
├── config/
│   └── db.php                  # PDO connection + DB constants
│
├── database/
│   └── skillpro_db.sql         # Full DB schema + seed data
│
├── includes/
│   ├── auth.php                # Session helpers & role guards
│   ├── functions.php           # Utilities (sanitize, flash, CSRF, …)
│   ├── header.php              # Public navbar
│   └── footer.php              # Public footer
│
├── instructor/                 # Instructor panel pages
│   ├── partials/
│   │   ├── instructor_header.php
│   │   └── instructor_footer.php
│   ├── index.php               # Dashboard
│   ├── courses.php             # Assigned courses
│   └── schedules.php           # Class schedules
│
├── student/                    # Student portal pages
│   ├── partials/
│   │   ├── student_header.php
│   │   └── student_footer.php
│   ├── index.php               # Dashboard
│   ├── courses.php             # Enrolled courses
│   ├── search.php              # Browse & search all courses
│   └── enroll.php              # Enroll in a course
│
├── contact.php                 # Public contact form
├── courses.php                 # Public course catalogue
├── index.php                   # Public home page
├── login.php                   # Login (all roles)
├── logout.php                  # Session destroy
├── register.php                # Student registration
├── .gitignore
├── README.md
└── test_cases.md
```

---

## 🗄 Database Schema

| Table         | Description                                                  |
|---------------|--------------------------------------------------------------|
| `users`       | All users — id, name, email, password (bcrypt), role, timestamps |
| `instructors` | Instructor profiles linked to `users` — expertise, bio, photo |
| `courses`     | Course catalogue — title, category, duration, fee, description, instructor FK |
| `enrollments` | Student ↔ Course join — mode (online/on-site), enrollment date |
| `inquiries`   | Public contact form submissions — name, email, message, status |
| `schedules`   | Class timetable — course FK, date, time, venue               |
| `notices`     | Admin notices displayed on home page and student dashboard   |

---

## 🚀 Development Notes

- The application uses no third-party PHP libraries — plain PDO only.
- To extend a role's panel, duplicate any existing panel page and include the relevant `partials/` header/footer.
- All currency values are stored as `DECIMAL(10,2)` and formatted via `formatFee()` in `includes/functions.php`.
- Flash messages are stored in `$_SESSION['flash']` and rendered once by `displayFlash()`.
- CSRF tokens are stored in `$_SESSION['csrf_token']` and validated with constant-time `hash_equals()`.

---

## 📄 License

This project is for educational/portfolio purposes. Feel free to adapt it for your own institute or learning projects.
