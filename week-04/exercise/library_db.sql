/*
 * INS3064 - Week 04 - Exercise C (bonus): library_db
 * Name: Do To Uyen | Student ID: 23070507
 * Books, members and a borrowings junction table (RESTRICT foreign keys).
 * Re-runnable: starts with DROP DATABASE IF EXISTS.
 */

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

CREATE TABLE books (
    book_id           INT AUTO_INCREMENT PRIMARY KEY,
    isbn              VARCHAR(20)  NOT NULL UNIQUE,
    title             VARCHAR(200) NOT NULL,
    author            VARCHAR(150) NOT NULL,
    total_copies      INT NOT NULL DEFAULT 1,
    available_copies  INT NOT NULL DEFAULT 1,
    CHECK (available_copies >= 0 AND available_copies <= total_copies)
) ENGINE=InnoDB;

CREATE TABLE members (
    member_id  INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    joined_on  DATE NOT NULL DEFAULT (CURRENT_DATE)
) ENGINE=InnoDB;

CREATE TABLE borrowings (
    borrowing_id  INT AUTO_INCREMENT PRIMARY KEY,
    book_id       INT NOT NULL,
    member_id     INT NOT NULL,
    borrow_date   DATE NOT NULL,
    due_date      DATE NOT NULL,
    return_date   DATE NULL,
    status        ENUM('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrow_book   FOREIGN KEY (book_id)   REFERENCES books(book_id)     ON DELETE RESTRICT,
    CONSTRAINT fk_borrow_member FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO books (isbn, title, author, total_copies, available_copies) VALUES
    ('978-0-13-110362-7', 'The C Programming Language', 'Kernighan & Ritchie', 3, 2),
    ('978-0-596-00927-4', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 2, 2);
INSERT INTO members (full_name, email, joined_on) VALUES
    ('Nguyen Van An', 'an@example.com', '2026-01-10'),
    ('Tran Thu Trang', 'trang@example.com', '2026-02-02');
INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, return_date, status) VALUES
    (1, 1, '2026-11-01', '2026-11-15', NULL, 'overdue'),
    (2, 2, '2026-11-20', '2026-12-04', '2026-12-01', 'returned');

SELECT b.title, m.full_name, br.status, br.return_date
FROM borrowings br
JOIN books b   ON br.book_id = b.book_id
JOIN members m ON br.member_id = m.member_id;
