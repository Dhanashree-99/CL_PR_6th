CREATE DATABASE IF NOT EXISTS campus_connect;
USE campus_connect;

-- 1. Students
CREATE TABLE students (
    studentId INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    semester INT NOT NULL
);

-- 2. Courses
CREATE TABLE courses (
    courseId INT AUTO_INCREMENT PRIMARY KEY,
    courseName VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL
);

-- 3. Attendance
CREATE TABLE attendance (
    attendanceId INT AUTO_INCREMENT PRIMARY KEY,
    studentId INT NOT NULL,
    course VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    status VARCHAR(20) NOT NULL,
    FOREIGN KEY (studentId) REFERENCES students(studentId) ON DELETE CASCADE
);

-- 4. Notices
CREATE TABLE notices (
    noticeId INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    date DATE NOT NULL
);

-- Sample Data (matching your Tutorial 6 examples)
INSERT INTO students (studentId, name, department, semester) VALUES
(101, 'Rahul Sharma', 'MCA', 1);

INSERT INTO courses (courseName, department) VALUES
('Web Technology', 'MCA'),
('Database Management Systems', 'MCA');

INSERT INTO attendance (attendanceId, studentId, course, date, status) VALUES
(501, 101, 'Web Technology', '2026-12-15', 'Present');

INSERT INTO notices (title, date) VALUES
('Internal Assessment starts next Monday', '2026-12-20');
INSERT INTO notices (title, date) VALUES
('OJT will be scheduled from 7th January', '2026-12-22');