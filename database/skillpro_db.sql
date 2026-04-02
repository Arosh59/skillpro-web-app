-- =============================================================
-- SkillPro Institute - MySQL Database Script
-- Database: skillpro_db
-- Created:  2026-04-01
-- Description: Full schema with sample data for SkillPro Web App
-- =============================================================

-- Drop and create the database
DROP DATABASE IF EXISTS skillpro_db;
CREATE DATABASE skillpro_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE skillpro_db;

-- =============================================================
-- TABLE: users
-- Stores all system users (admin, instructor, student)
-- =============================================================
CREATE TABLE users (
    id         INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,          -- bcrypt hash
    role       ENUM('admin','instructor','student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================================
-- TABLE: instructors
-- Instructor profile details (linked to users)
-- =============================================================
CREATE TABLE instructors (
    id        INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id   INT(11) UNSIGNED NOT NULL UNIQUE,  -- FK → users
    name      VARCHAR(100) NOT NULL,
    expertise VARCHAR(200) NOT NULL,
    email     VARCHAR(150) NOT NULL,
    bio       TEXT,
    CONSTRAINT fk_instructor_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================================
-- TABLE: courses
-- Course catalogue
-- =============================================================
CREATE TABLE courses (
    id            INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(200)    NOT NULL,
    category      VARCHAR(100)    NOT NULL,
    duration      VARCHAR(50)     NOT NULL,   -- e.g. "3 Months"
    fee           DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    instructor_id INT(11) UNSIGNED,            -- FK → instructors
    description   TEXT,
    created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_course_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================================
-- TABLE: enrollments
-- Student course enrollments
-- =============================================================
CREATE TABLE enrollments (
    id         INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT(11) UNSIGNED NOT NULL,       -- FK → users
    course_id  INT(11) UNSIGNED NOT NULL,       -- FK → courses
    mode       ENUM('online','on-site') NOT NULL DEFAULT 'online',
    enrolled_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_enroll_student
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_enroll_course
        FOREIGN KEY (course_id)  REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
) ENGINE=InnoDB;

-- =============================================================
-- TABLE: inquiries
-- Contact / inquiry submissions from visitors
-- =============================================================
CREATE TABLE inquiries (
    id         INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    message    TEXT         NOT NULL,
    status     ENUM('new','read','replied') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================================
-- TABLE: schedules
-- Class schedules linked to courses
-- =============================================================
CREATE TABLE schedules (
    id         INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id  INT(11) UNSIGNED NOT NULL,       -- FK → courses
    date       DATE         NOT NULL,
    time       TIME         NOT NULL,
    venue      VARCHAR(200),
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_schedule_course
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================================
-- TABLE: notices
-- Announcements / notices board
-- =============================================================
CREATE TABLE notices (
    id          INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200) NOT NULL,
    description TEXT         NOT NULL,
    date        DATE         NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================================
-- SAMPLE DATA
-- =============================================================

-- ---- Users (passwords are bcrypt of 'password123') -----------
INSERT INTO users (name, email, password, role) VALUES
('Admin User',       'admin@skillpro.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Dr. Sarah Ahmed',  'sarah@skillpro.com',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor'),
('Prof. James Miller','james@skillpro.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor'),
('Ms. Lisa Chen',    'lisa@skillpro.com',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor'),
('John Doe',         'john@student.com',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Jane Smith',       'jane@student.com',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Mike Johnson',     'mike@student.com',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

-- Note: All passwords above are bcrypt of 'password123'

-- ---- Instructors -----------------------------------------------
INSERT INTO instructors (user_id, name, expertise, email, bio) VALUES
(2, 'Dr. Sarah Ahmed',   'Web Development, PHP, MySQL',       'sarah@skillpro.com', 'Dr. Sarah has over 10 years of experience in full-stack web development and has taught at multiple universities.'),
(3, 'Prof. James Miller','Data Science, Python, Machine Learning','james@skillpro.com','Prof. James is a data scientist with expertise in AI/ML and has published research in top journals.'),
(4, 'Ms. Lisa Chen',     'Graphic Design, UI/UX, Adobe Suite','lisa@skillpro.com',  'Ms. Lisa is a certified UI/UX designer with a portfolio spanning Fortune 500 companies.');

-- ---- Courses ---------------------------------------------------
INSERT INTO courses (title, category, duration, fee, instructor_id, description) VALUES
('Full Stack Web Development',  'Web Development',   '6 Months',  25000.00, 1, 'Learn HTML, CSS, JavaScript, PHP, and MySQL to build complete web applications from scratch.'),
('Python for Data Science',     'Data Science',      '4 Months',  18000.00, 2, 'Master Python programming, NumPy, Pandas, Matplotlib, and Scikit-learn for data analysis.'),
('UI/UX Design Fundamentals',   'Design',            '3 Months',  15000.00, 3, 'Learn design principles, wireframing, prototyping, and tools like Figma and Adobe XD.'),
('Digital Marketing Mastery',   'Marketing',         '2 Months',  10000.00, 1, 'Comprehensive course covering SEO, SEM, social media marketing, and content strategy.'),
('Machine Learning with Python','Artificial Intelligence','5 Months',22000.00, 2, 'Deep dive into supervised and unsupervised learning, neural networks, and model deployment.'),
('Advanced JavaScript & React', 'Web Development',   '3 Months',  16000.00, 1, 'Master modern JavaScript ES6+, React.js, Redux, and build production-grade SPAs.'),
('Graphic Design with Adobe',   'Design',            '2 Months',   8000.00, 3, 'Learn Photoshop, Illustrator, and InDesign for professional graphic design.'),
('Business Communication',      'Business',          '1 Month',    5000.00, 2, 'Enhance professional communication skills including writing, presentations, and negotiation.');

-- ---- Enrollments -----------------------------------------------
INSERT INTO enrollments (student_id, course_id, mode) VALUES
(5, 1, 'online'),
(5, 3, 'on-site'),
(6, 2, 'online'),
(6, 5, 'online'),
(7, 1, 'on-site'),
(7, 4, 'online');

-- ---- Inquiries -------------------------------------------------
INSERT INTO inquiries (name, email, message, status) VALUES
('Alice Brown',  'alice@example.com',  'I am interested in the Web Development course. Could you provide more information about the schedule and payment options?', 'new'),
('Bob Wilson',   'bob@example.com',    'Do you offer any scholarships or discounts for students?', 'read'),
('Carol Davis',  'carol@example.com',  'I want to know the difference between online and on-site learning modes.', 'replied'),
('David Lee',    'david@example.com',  'Are there any prerequisites for the Machine Learning course?', 'new');

-- ---- Schedules -------------------------------------------------
INSERT INTO schedules (course_id, date, time, venue) VALUES
(1, '2026-04-10', '09:00:00', 'Room A101 / Online'),
(1, '2026-04-17', '09:00:00', 'Room A101 / Online'),
(2, '2026-04-12', '11:00:00', 'Lab B201 / Online'),
(2, '2026-04-19', '11:00:00', 'Lab B201 / Online'),
(3, '2026-04-15', '14:00:00', 'Studio C301'),
(4, '2026-04-20', '10:00:00', 'Online'),
(5, '2026-04-22', '13:00:00', 'Lab B202 / Online'),
(6, '2026-04-25', '16:00:00', 'Online');

-- ---- Notices ---------------------------------------------------
INSERT INTO notices (title, description, date) VALUES
('New Batch Starting April 2026',           'We are excited to announce that a new batch for Full Stack Web Development and Data Science courses will commence on April 10, 2026. Register now to secure your seat!', '2026-04-01'),
('Holiday Notice – Eid al-Fitr',            'The institute will remain closed from April 8–10, 2026 for Eid al-Fitr celebrations. Online classes will resume on April 11, 2026.', '2026-04-01'),
('Scholarship Applications Open',           'SkillPro Institute is offering merit-based scholarships covering up to 50% of course fees. Applications are open until April 20, 2026.', '2026-03-25'),
('Guest Lecture: AI in Modern Business',    'Join us for an exclusive guest lecture by industry expert Mr. Robert Chang on April 18, 2026 at 3:00 PM. Registration is free for enrolled students.', '2026-03-20'),
('Updated Course Curriculum for 2026',      'We have updated our Web Development and Data Science course curricula to include the latest technologies. Check the courses page for details.', '2026-03-15');

-- =============================================================
-- END OF SCRIPT
-- =============================================================
