-- Create database
CREATE DATABASE IF NOT EXISTS course_system;
USE course_system;

-- Create students table
CREATE TABLE students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create instructors table
CREATE TABLE instructors (
    instructor_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    department VARCHAR(100) NOT NULL
);

-- Create courses table
CREATE TABLE courses (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    credits INT CHECK(credits >= 1 AND credits <= 5),
    duration_weeks INT CHECK(duration_weeks > 0),
    instructor_id INT,
    available_seats INT CHECK(available_seats >= 0),
    FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id) ON DELETE SET NULL
);

-- Create enrollments table
CREATE TABLE enrollments (
    enrollment_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    course_id INT,
    enrollment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- Create indexes for performance
CREATE INDEX idx_student_name ON students(name);
CREATE INDEX idx_course_code ON courses(course_code);

-- Create view for course enrollment summary
CREATE VIEW course_enrollment_summary AS
SELECT 
    c.course_id,
    c.course_code,
    c.title,
    c.credits,
    c.duration_weeks,
    c.available_seats,
    i.name AS instructor_name,
    i.department,
    COUNT(e.student_id) AS enrolled_students
FROM courses c
LEFT JOIN instructors i ON c.instructor_id = i.instructor_id
LEFT JOIN enrollments e ON c.course_id = e.course_id
GROUP BY c.course_id;

-- Create trigger to update available seats when enrollment is added
DELIMITER $$
CREATE TRIGGER after_enrollment_insert
AFTER INSERT ON enrollments
FOR EACH ROW
BEGIN
    UPDATE courses 
    SET available_seats = available_seats - 1 
    WHERE course_id = NEW.course_id AND available_seats > 0;
END$$
DELIMITER ;

-- Create trigger to update available seats when enrollment is deleted
DELIMITER $$
CREATE TRIGGER after_enrollment_delete
AFTER DELETE ON enrollments
FOR EACH ROW
BEGIN
    UPDATE courses 
    SET available_seats = available_seats + 1 
    WHERE course_id = OLD.course_id;
END$$
DELIMITER ;

-- Insert sample data
INSERT INTO instructors (name, email, department) VALUES
('Dr. Sarah Johnson', 'sarah.johnson@university.edu', 'Computer Science'),
('Prof. Michael Chen', 'michael.chen@university.edu', 'Mathematics'),
('Dr. Emily Wilson', 'emily.wilson@university.edu', 'Physics'),
('Prof. David Brown', 'david.brown@university.edu', 'Engineering');

INSERT INTO courses (course_code, title, description, credits, duration_weeks, instructor_id, available_seats) VALUES
('CS101', 'Introduction to Programming', 'Fundamentals of programming using Python', 3, 14, 1, 30),
('MATH201', 'Calculus I', 'Differential and integral calculus', 4, 16, 2, 25),
('PHY101', 'General Physics', 'Mechanics, thermodynamics, and waves', 4, 16, 3, 20),
('ENG202', 'Data Structures and Algorithms', 'Advanced data structures and algorithm analysis', 3, 14, 1, 15),
('CS301', 'Database Systems', 'Design and implementation of database systems', 3, 14, 4, 20);

-- Insert admin user (password: admin123)
INSERT INTO students (name, email, password) VALUES
('Admin User', 'admin@course.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample students (password: password)
INSERT INTO students (name, email, password) VALUES
('John Smith', 'john.smith@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Emma Davis', 'emma.davis@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Alex Johnson', 'alex.johnson@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');