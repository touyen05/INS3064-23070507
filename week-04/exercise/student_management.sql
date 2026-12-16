/*
 * INS3064 - Week 04 - Exercise A: student_management
 * Name: Do To Uyen | Student ID: 23070507
 * Classes and students with a foreign key (ON DELETE SET NULL).
 * Re-runnable: starts with DROP DATABASE IF EXISTS.
 */

DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

CREATE TABLE classes (
    class_id    INT AUTO_INCREMENT PRIMARY KEY,
    class_name  VARCHAR(50)  NOT NULL,
    homeroom    VARCHAR(100) NULL
) ENGINE=InnoDB;

CREATE TABLE students (
    student_id  INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    gender      ENUM('male','female','other') NOT NULL,
    class_id    INT NULL,
    CONSTRAINT fk_students_class FOREIGN KEY (class_id)
        REFERENCES classes(class_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Bonus: sample data
INSERT INTO classes (class_name, homeroom) VALUES
    ('IS2023A', 'Ms. Lan'),
    ('IS2023B', 'Mr. Hung');

INSERT INTO students (full_name, email, gender, class_id) VALUES
    ('Nguyen Van An',   'an.nguyen@example.com',   'male',   1),
    ('Tran Thu Trang',  'trang.tran@example.com',  'female', 1),
    ('Le Minh Duc',     'duc.le@example.com',      'male',   2),
    ('Pham Hong Anh',   'anh.pham@example.com',    'female', 2);

SELECT s.student_id, s.full_name, s.gender, c.class_name
FROM students s
LEFT JOIN classes c ON s.class_id = c.class_id;
