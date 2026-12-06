CREATE DATABASE college_db;

USE college_db;

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    duration VARCHAR(50),
    status VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    course_id INT,
    fee DECIMAL(10,2),
    rollno VARCHAR(20),
    phone VARCHAR(15),
    address VARCHAR(100),
    dob DATE,
    status VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
INSERT INTO courses (title, duration, status)
VALUES
('BIM', '4 Years', 'active'),
('BCA', '4 Years', 'active'),
('BIT', '4 Years', 'active');
SELECT * FROM courses;

INSERT INTO students
(name, course_id, fee, rollno, phone, address, dob, status)
VALUES
('Ram', 1, 50000, '101', '9800000001', 'Kathmandu', '2004-01-10', 'active'),
('Sita', 2, 45000, '102', '9800000002', 'Pokhara', '2003-05-15', 'active'),
('Hari', 3, 55000, '103', '9800000003', 'Lalitpur', '2004-08-20', 'inactive');