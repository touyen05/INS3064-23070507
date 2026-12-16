/*
 * INS3064 - Week 06 - Exercise C (bonus): Normalize This
 * Name: Do To Uyen | Student ID: 23070507
 * Split a flat student-course table into students, instructors, courses and enrollments.
 * Re-runnable: starts with DROP DATABASE IF EXISTS.
 */

DROP DATABASE IF EXISTS normalize_db;
CREATE DATABASE normalize_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE normalize_db;

-- Un-normalised table: student, course and instructor data repeated on every row.
CREATE TABLE flat_data (
    student_code     VARCHAR(10),
    student_name     VARCHAR(100),
    course_code      VARCHAR(10),
    course_name      VARCHAR(100),
    instructor_name  VARCHAR(100),
    instructor_email VARCHAR(150),
    grade            DECIMAL(3,1)
) ENGINE=InnoDB;

INSERT INTO flat_data VALUES
    ('SV001', 'Nguyen Van An',  'INS3064', 'PHP and MySQL', 'Dr. Hieu', 'hieu@example.com', 8.5),
    ('SV001', 'Nguyen Van An',  'INS3010', 'Databases',     'Dr. Lan',  'lan@example.com',  7.0),
    ('SV002', 'Tran Thu Trang', 'INS3064', 'PHP and MySQL', 'Dr. Hieu', 'hieu@example.com', 9.0);

-- 3NF design: every fact is stored once.
CREATE TABLE students (
    student_code  VARCHAR(10) PRIMARY KEY,
    student_name  VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE instructors (
    instructor_id    INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name  VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE courses (
    course_code    VARCHAR(10) PRIMARY KEY,
    course_name    VARCHAR(100) NOT NULL,
    instructor_id  INT NOT NULL,
    FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    student_code  VARCHAR(10) NOT NULL,
    course_code   VARCHAR(10) NOT NULL,
    grade         DECIMAL(3,1) NULL,
    PRIMARY KEY (student_code, course_code),
    FOREIGN KEY (student_code) REFERENCES students(student_code),
    FOREIGN KEY (course_code)  REFERENCES courses(course_code)
) ENGINE=InnoDB;

-- Move the data from the flat table into the normalised tables.
INSERT INTO students (student_code, student_name)
    SELECT DISTINCT student_code, student_name FROM flat_data;

INSERT INTO instructors (instructor_name, instructor_email)
    SELECT DISTINCT instructor_name, instructor_email FROM flat_data;

INSERT INTO courses (course_code, course_name, instructor_id)
    SELECT DISTINCT f.course_code, f.course_name, i.instructor_id
    FROM flat_data f
    JOIN instructors i ON i.instructor_email = f.instructor_email;

INSERT INTO enrollments (student_code, course_code, grade)
    SELECT student_code, course_code, grade FROM flat_data;

-- Check: the same report as the flat table, rebuilt with JOINs.
SELECT s.student_name, c.course_name, i.instructor_name, e.grade
FROM enrollments e
JOIN students s    ON s.student_code = e.student_code
JOIN courses c     ON c.course_code = e.course_code
JOIN instructors i ON i.instructor_id = c.instructor_id;
