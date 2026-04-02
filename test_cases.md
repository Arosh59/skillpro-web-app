# SkillPro Institute — Test Cases

Comprehensive manual test cases for the SkillPro Institute Web Application.

---

## Legend

| Symbol | Meaning         |
|--------|-----------------|
| ✅     | Expected: Pass  |
| ❌     | Expected: Fail  |
| 🔒     | Security test   |

---

## 1. User Registration (`register.php`)

| TC# | Test Scenario                              | Input                                                                                 | Expected Result                                                   | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|-------------------------------------------------------------------|--------|
| R01 | Valid registration                         | Name: "Alice Brown", Email: alice@test.com, Password: Password1, Confirm: Password1   | ✅ Redirected to login with "Registration successful!" flash msg  |        |
| R02 | Duplicate email                            | Email already existing in DB (e.g. john@student.com)                                 | ❌ "This email is already registered." error on form             |        |
| R03 | Empty name                                 | Name: "" (blank)                                                                      | ❌ "Name must be between 2 and 100 characters." error            |        |
| R04 | Name too short                             | Name: "A"                                                                             | ❌ "Name must be between 2 and 100 characters." error            |        |
| R05 | Invalid email format                       | Email: "notanemail"                                                                   | ❌ "Please enter a valid email address." error                   |        |
| R06 | Password too short                         | Password: "pass1A" (6 chars)                                                          | ❌ "Password must be at least 8 characters …" error              |        |
| R07 | Password missing uppercase                 | Password: "password1"                                                                 | ❌ "Password must contain at least one uppercase letter." error  |        |
| R08 | Password missing digit                     | Password: "Password"                                                                  | ❌ "Password must contain at least one number." error            |        |
| R09 | Passwords do not match                     | Password: "Password1", Confirm: "Password2"                                           | ❌ "Passwords do not match." error                               |        |
| R10 | CSRF token missing / tampered              | Submit form with CSRF token removed from POST data                                    | 🔒 ❌ "Invalid CSRF token." error                                |        |
| R11 | XSS in name field                          | Name: `<script>alert(1)</script>`                                                     | 🔒 ✅ Script stored escaped / rendered as plain text             |        |

---

## 2. Login (`login.php`)

| TC# | Test Scenario                              | Input                                                                                 | Expected Result                                                   | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|-------------------------------------------------------------------|--------|
| L01 | Valid admin login                          | admin@skillpro.com / password123                                                      | ✅ Redirected to `/admin/`                                        |        |
| L02 | Valid instructor login                     | sarah@skillpro.com / password123                                                      | ✅ Redirected to `/instructor/`                                   |        |
| L03 | Valid student login                        | john@student.com / password123                                                        | ✅ Redirected to `/student/`                                      |        |
| L04 | Wrong password                             | john@student.com / wrongpassword                                                      | ❌ Generic "Invalid email or password." error (no user hint)     |        |
| L05 | Non-existent email                         | nobody@fake.com / password123                                                         | ❌ Generic "Invalid email or password." error                     |        |
| L06 | Empty email                                | Email: ""                                                                             | ❌ "Email is required." error                                     |        |
| L07 | Empty password                             | Password: ""                                                                          | ❌ "Password is required." error                                  |        |
| L08 | CSRF token tampered                        | Modify `csrf_token` POST value                                                        | 🔒 ❌ "Invalid CSRF token." error                                |        |
| L09 | Already logged-in user visits login page   | Navigate to login.php with active session                                             | ✅ Redirected to role's dashboard (no re-login needed)           |        |

---

## 3. Logout (`logout.php`)

| TC# | Test Scenario                              | Expected Result                                                                       | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|--------|
| LO1 | Logged-in user clicks Logout               | Session destroyed, redirected to login.php with "You have been logged out." flash    |        |
| LO2 | Visiting protected page after logout       | Redirected back to login.php (session no longer valid)                               |        |

---

## 4. Role-Based Access Control 🔒

| TC# | Test Scenario                                                     | Expected Result                                                    | Status |
|-----|-------------------------------------------------------------------|--------------------------------------------------------------------|--------|
| AC1 | Guest visits `/admin/`                                            | Redirected to login.php                                            |        |
| AC2 | Guest visits `/student/`                                          | Redirected to login.php                                            |        |
| AC3 | Guest visits `/instructor/`                                       | Redirected to login.php                                            |        |
| AC4 | Student (john@student.com) visits `/admin/`                       | Redirected to `/student/` (wrong role)                             |        |
| AC5 | Student visits `/instructor/`                                     | Redirected to `/student/` (wrong role)                             |        |
| AC6 | Instructor visits `/admin/`                                       | Redirected to `/instructor/` (wrong role)                          |        |
| AC7 | Instructor visits `/student/`                                     | Redirected to `/instructor/` (wrong role)                          |        |
| AC8 | Admin visits `/student/`                                          | Redirected to `/admin/` (wrong role)                               |        |

---

## 5. Admin — Course Management

| TC# | Test Scenario                              | Steps                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| CM1 | View all courses                           | Login as admin → Admin Courses                                                        | ✅ Table shows all courses with instructor and actions        |        |
| CM2 | Add valid course                           | Click Add Course → fill all fields → Submit                                           | ✅ Course added, redirected to list with success flash        |        |
| CM3 | Add course — missing title                 | Submit form with blank title                                                          | ❌ "Title is required." validation error                      |        |
| CM4 | Add course — negative fee                  | Fee: -500                                                                             | ❌ "Fee must be a positive number." validation error          |        |
| CM5 | Edit existing course                       | Click Edit on any course → change title → Submit                                      | ✅ Course updated in DB, redirected to list with success flash |        |
| CM6 | Edit non-existent course                   | Navigate to `edit_course.php?id=99999`                                                | ❌ Redirected to course list with "Course not found." flash   |        |
| CM7 | Delete course with confirmation            | Click Delete → accept browser/JS confirm dialog → POST submitted                     | ✅ Course deleted, redirected to list                         |        |
| CM8 | Delete course — CSRF token tampered        | Intercept POST, change `csrf_token`                                                   | 🔒 ❌ "Invalid CSRF token." error                            |        |

---

## 6. Admin — User Management

| TC# | Test Scenario                              | Steps                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| UM1 | View all users                             | Login as admin → Admin Users                                                          | ✅ All users listed with role badges                          |        |
| UM2 | Delete another user                        | Click Delete on a non-admin user → confirm                                            | ✅ User removed from DB and list                              |        |
| UM3 | Self-delete prevention                     | Attempt to delete own admin account                                                   | 🔒 ❌ "You cannot delete your own account." error            |        |

---

## 7. Admin — Inquiry Management

| TC# | Test Scenario                              | Steps                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| IM1 | View inquiries                             | Login as admin → Inquiries                                                            | ✅ Table shows all inquiries; new ones highlighted            |        |
| IM2 | Update status to "read"                    | Select "read" from dropdown → Update                                                  | ✅ Status updated in DB, page reloads with updated value      |        |
| IM3 | Update status to "replied"                 | Select "replied" from dropdown → Update                                               | ✅ Status updated to "replied"                                |        |

---

## 8. Admin — Notices

| TC# | Test Scenario                              | Steps                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| NO1 | Add a new notice                           | Fill title + content → Add Notice                                                     | ✅ Notice appears in list and on home page                    |        |
| NO2 | Add notice — missing title                 | Submit with blank title                                                               | ❌ Validation error displayed                                 |        |
| NO3 | Delete a notice                            | Click Delete → confirm                                                                | ✅ Notice removed from DB and list                            |        |

---

## 9. Admin — Schedules

| TC# | Test Scenario                              | Steps                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| SC1 | Add a schedule                             | Select course, set date/time/venue → Add Schedule                                     | ✅ Schedule appears in table                                  |        |
| SC2 | Add schedule — past date                   | Set date in the past                                                                  | ✅ Allowed (no past-date restriction; shown as "Past" in instructor view) |  |
| SC3 | Delete a schedule                          | Click Delete → confirm                                                                | ✅ Schedule removed                                           |        |

---

## 10. Student — Enrollment

| TC# | Test Scenario                              | Steps                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| EN1 | Enroll in a course (online mode)           | Login as student → Search → click Enroll on a course → select Online → Confirm        | ✅ Enrolled; redirected to "My Courses" with success flash    |        |
| EN2 | Enroll in a course (on-site mode)          | Same as EN1 but select On-site                                                        | ✅ Enrolled with mode "on-site"                               |        |
| EN3 | Duplicate enrollment prevention            | Attempt to enroll in a course already enrolled in                                     | 🔒 ❌ "You are already enrolled …" flash; redirected to dashboard |    |
| EN4 | Invalid / non-existent course ID           | Navigate to `student/enroll.php?course_id=99999`                                      | ❌ Redirected with "Course not found." flash                  |        |
| EN5 | Enroll without selecting mode              | Submit enrollment form without choosing online/on-site                                | ❌ "Please select an enrollment mode." error                  |        |
| EN6 | CSRF token tampered on enrollment          | Modify `csrf_token` POST value                                                        | 🔒 ❌ "Invalid CSRF token." error                            |        |
| EN7 | View enrolled courses                      | Login as student → My Courses                                                         | ✅ Only enrolled courses shown with mode and enrollment date  |        |

---

## 11. Student — Course Search (`student/search.php`)

| TC# | Test Scenario                              | Input                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| SR1 | Search by keyword                          | Keyword: "Web"                                                                        | ✅ Only courses matching "Web" in title/description shown     |        |
| SR2 | Filter by category                         | Category: "Technology"                                                                | ✅ Only Technology courses shown                              |        |
| SR3 | Filter by duration                         | Duration: "3 months"                                                                  | ✅ Only 3-month courses shown                                 |        |
| SR4 | Combined filters                           | Keyword: "Design", Category: "Design"                                                 | ✅ Courses matching both conditions shown                     |        |
| SR5 | No results                                 | Keyword: "zzznomatch"                                                                 | ✅ "No courses found." message shown                          |        |
| SR6 | Already-enrolled badge                     | Search while enrolled in ≥1 course                                                    | ✅ "Enrolled" badge shown on enrolled courses; "Enroll" button on others |   |

---

## 12. Public Contact Form (`contact.php`)

| TC# | Test Scenario                              | Input                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| CF1 | Valid submission                           | Name, valid email, message ≥ 10 chars                                                 | ✅ Stored in `inquiries` table; success flash shown           |        |
| CF2 | Empty name                                 | Name: ""                                                                              | ❌ "Name is required." error                                  |        |
| CF3 | Invalid email                              | Email: "bademail"                                                                     | ❌ "Valid email is required." error                           |        |
| CF4 | Message too short                          | Message: "Hi" (< 10 chars)                                                            | ❌ "Message must be at least 10 characters." error            |        |
| CF5 | XSS in message                             | Message: `<script>alert(1)</script> is my query`                                      | 🔒 ✅ Stored escaped; rendered as plain text in admin panel   |        |

---

## 13. Public Course Catalogue (`courses.php`)

| TC# | Test Scenario                              | Expected Result                                               | Status |
|-----|--------------------------------------------|-----------------------------------------------------------------|--------|
| PC1 | View all courses (no filter)               | ✅ All active courses displayed as cards                       |        |
| PC2 | Live search via JS (no page reload)        | Type in search box → cards filtered instantly                  |        |
| PC3 | "Login to Enroll" for guests               | Course cards show "Login to Enroll" link (not "Enroll Now")    |        |
| PC4 | "Enroll Now" for logged-in students        | Login as student → courses.php → "Enroll Now" links visible    |        |

---

## 14. Instructor Panel

| TC# | Test Scenario                              | Steps                                                                                 | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| IP1 | Dashboard loads correctly                  | Login as sarah@skillpro.com                                                           | ✅ KPIs and recent courses shown for Sarah's courses only     |        |
| IP2 | Courses list — only assigned courses       | Instructor Courses page                                                               | ✅ Only courses assigned to this instructor shown             |        |
| IP3 | Schedules — past/upcoming pill             | Instructor Schedules page                                                             | ✅ Past classes show "Past" badge; future show "Upcoming"     |        |
| IP4 | Instructor cannot access admin pages       | Navigate to `/admin/`                                                                 | 🔒 Redirected to `/instructor/`                              |        |

---

## 15. Passwords & Data Security

| TC# | Test Scenario                              | Method                                                                                | Expected Result                                               | Status |
|-----|--------------------------------------------|---------------------------------------------------------------------------------------|---------------------------------------------------------------|--------|
| PS1 | Passwords stored hashed                    | Check `users` table in phpMyAdmin                                                     | 🔒 Password column shows bcrypt hash starting with `$2y$`    |        |
| PS2 | SQL injection in login email               | Email: `' OR 1=1 --`                                                                  | 🔒 ❌ PDO prepared statement prevents injection; login fails  |        |
| PS3 | SQL injection in course search             | Keyword: `'; DROP TABLE courses; --`                                                  | 🔒 ❌ PDO prepared statement prevents injection              |        |
| PS4 | Direct file access to config               | Navigate to `http://localhost/skillpro-web-app/config/db.php`                         | 🔒 Blank page or PHP error (no credentials exposed to browser) |     |

---

*End of Test Cases*
