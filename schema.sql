-- MyEduConnect Database Schema
-- CCS6324 Ethical Hacking & Penetration Testing
-- WARNING: Deliberately vulnerable for educational purposes only

CREATE DATABASE IF NOT EXISTS myeduconnect;
USE myeduconnect;

-- Users table (passwords stored as MD5 - deliberate crypto weakness)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    role ENUM('student', 'teacher', 'admin') DEFAULT 'student',
    bio TEXT,
    avatar VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    teacher_id INT,
    category VARCHAR(50),
    price DECIMAL(10,2) DEFAULT 0.00,
    thumbnail VARCHAR(255) DEFAULT 'default_course.png',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id)
);

-- Enrolments table
CREATE TABLE enrolments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    course_id INT,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- Payments table (stores card number in cleartext - deliberate crypto weakness)
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    course_id INT,
    amount DECIMAL(10,2),
    card_number VARCHAR(20),
    card_name VARCHAR(100),
    card_expiry VARCHAR(10),
    status ENUM('success', 'failed', 'pending') DEFAULT 'pending',
    paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- Comments table (XSS vector)
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    user_id INT,
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Announcements table
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    content TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed data: Admin user (password: admin123 md5 hashed)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@myeduconnect.edu.my', md5('admin123'), 'System Administrator', 'admin'),
('teacher1', 'teacher1@myeduconnect.edu.my', md5('teacher123'), 'Dr. Amirul Hasan', 'teacher'),
('teacher2', 'teacher2@myeduconnect.edu.my', md5('teacher456'), 'Ms. Priya Nair', 'teacher'),
('student1', 'student1@myeduconnect.edu.my', md5('student123'), 'Ahmad Zulkifli', 'student'),
('student2', 'student2@myeduconnect.edu.my', md5('student456'), 'Nurul Aina', 'student');

-- Seed data: Courses
INSERT INTO courses (title, description, teacher_id, category, price) VALUES
('Introduction to Python Programming', 'Learn Python from scratch. Covers variables, loops, functions and OOP.', 2, 'Programming', 49.90),
('Web Development with HTML & CSS', 'Build modern websites using HTML5 and CSS3. Includes responsive design.', 2, 'Web Development', 39.90),
('Data Structures and Algorithms', 'Master fundamental data structures and algorithm design techniques.', 3, 'Computer Science', 59.90),
('Digital Marketing Fundamentals', 'Learn SEO, social media marketing, and content strategy.', 3, 'Marketing', 29.90),
('Cybersecurity Essentials', 'Introduction to cybersecurity concepts, threats, and defences.', 2, 'Security', 69.90),
('Mathematics for Computing', 'Discrete mathematics, logic, and statistics for computing students.', 3, 'Mathematics', 34.90),
('Mobile App Development', 'Build Android apps using Java and Android Studio.', 2, 'Mobile', 54.90),
('Database Management Systems', 'SQL, database design, normalisation, and administration.', 3, 'Database', 44.90);

-- Seed data: Enrolments
INSERT INTO enrolments (user_id, course_id) VALUES (4, 1), (4, 2), (5, 1), (5, 3);

-- Seed data: Comments (includes stored XSS payload as example)
INSERT INTO comments (course_id, user_id, content) VALUES
(1, 4, 'Great course! Really helped me understand Python basics.'),
(1, 5, 'The instructor explains things very clearly.'),
(2, 4, 'Loved the hands-on projects in this course.');

-- Seed data: Announcements
INSERT INTO announcements (title, content, created_by) VALUES
('Welcome to MyEduConnect!', 'We are excited to launch our new learning platform for Malaysian students.', 1),
('New Courses Available', 'Check out our latest courses in Cybersecurity and Mobile Development.', 1);
