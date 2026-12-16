/*
 * INS3064 - Week 06 - Exercise A: Blog database design
 * Name: Do To Uyen | Student ID: 23070507
 * blog_users, categories, posts, comments, tags and a post_tags junction table.
 * Re-runnable: starts with DROP DATABASE IF EXISTS.
 */

DROP DATABASE IF EXISTS blog_db;
CREATE DATABASE blog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_db;

CREATE TABLE blog_users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(150) NOT NULL UNIQUE,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    category_id    INT AUTO_INCREMENT PRIMARY KEY,
    category_name  VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE posts (
    post_id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    category_id  INT NULL,
    title        VARCHAR(200) NOT NULL,
    body         TEXT NOT NULL,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- Deleting a user deletes their posts; deleting a category keeps the posts.
    CONSTRAINT fk_posts_user     FOREIGN KEY (user_id)     REFERENCES blog_users(user_id)   ON DELETE CASCADE,
    CONSTRAINT fk_posts_category FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE comments (
    comment_id  INT AUTO_INCREMENT PRIMARY KEY,
    post_id     INT NOT NULL,
    user_id     INT NOT NULL,
    content     TEXT NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_post FOREIGN KEY (post_id) REFERENCES posts(post_id)       ON DELETE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES blog_users(user_id)  ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tags (
    tag_id    INT AUTO_INCREMENT PRIMARY KEY,
    tag_name  VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Many-to-many between posts and tags, composite primary key.
CREATE TABLE post_tags (
    post_id  INT NOT NULL,
    tag_id   INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    CONSTRAINT fk_pt_post FOREIGN KEY (post_id) REFERENCES posts(post_id) ON DELETE CASCADE,
    CONSTRAINT fk_pt_tag  FOREIGN KEY (tag_id)  REFERENCES tags(tag_id)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample data to prove the design works
INSERT INTO blog_users (username, email) VALUES ('uyen', 'uyen@example.com'), ('minh', 'minh@example.com');
INSERT INTO categories (category_name) VALUES ('PHP'), ('Databases');
INSERT INTO posts (user_id, category_id, title, body) VALUES
    (1, 1, 'Hello PHP',  'My first PHP post.'),
    (2, 2, 'Why MySQL?', 'Notes about MySQL.');
INSERT INTO comments (post_id, user_id, content) VALUES (1, 2, 'Nice post!');
INSERT INTO tags (tag_name) VALUES ('beginner'), ('sql');
INSERT INTO post_tags (post_id, tag_id) VALUES (1, 1), (2, 1), (2, 2);

SELECT p.title, GROUP_CONCAT(t.tag_name) AS tags
FROM posts p
JOIN post_tags pt ON pt.post_id = p.post_id
JOIN tags t ON t.tag_id = pt.tag_id
GROUP BY p.post_id, p.title;
