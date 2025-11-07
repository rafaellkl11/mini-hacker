-- Create the database
CREATE DATABASE IF NOT EXISTS mini_hacker_news;
USE mini_hacker_news;

-- Create the tables
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    url VARCHAR(500) NOT NULL,
    user_id INT NOT NULL,
    votes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample users (passwords are all 'password123' hashed)
INSERT INTO users (username, password_hash) VALUES 
('alice_dev', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('bob_coder', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('carol_tech', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('dave_hacker', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample posts
INSERT INTO posts (title, url, user_id, votes, created_at) VALUES 
('PHP 8.4 Released with New Features', 'https://www.php.net/releases/8.4/en.php', 1, 42, NOW() - INTERVAL 2 HOUR),
('The Future of Web Development: A 2024 Perspective', 'https://example.com/future-web-dev', 2, 28, NOW() - INTERVAL 4 HOUR),
('Why SQLite is Perfect for Learning Database Concepts', 'https://sqlite.org/perfect-for-learning.html', 3, 35, NOW() - INTERVAL 1 DAY),
('Building a Simple MVC Framework from Scratch', 'https://devblog.com/build-mvc-from-scratch', 1, 19, NOW() - INTERVAL 3 DAY),
('The Psychology of Good Code Comments', 'https://codingpsychology.com/good-comments', 4, 57, NOW() - INTERVAL 6 HOUR),
('Introduction to REST API Design Principles', 'https://api-design-guide.com/rest-basics', 2, 31, NOW() - INTERVAL 2 DAY),
('CSS Grid vs Flexbox: When to Use What', 'https://css-tricks.com/grid-vs-flexbox', 3, 24, NOW() - INTERVAL 8 HOUR);

-- Insert sample comments
INSERT INTO comments (post_id, user_id, body, created_at) VALUES 
(1, 2, 'Great overview of the new features! The new short closure syntax looks really clean.', NOW() - INTERVAL 1 HOUR),
(1, 3, 'I''ve been using the beta for a month. The performance improvements are noticeable!', NOW() - INTERVAL 30 MINUTE),
(1, 4, 'Does anyone know when major frameworks will support this?', NOW() - INTERVAL 15 MINUTE),

(2, 1, 'Interesting perspective, but I think you''re underestimating the staying power of server-side rendering.', NOW() - INTERVAL 3 HOUR),
(2, 4, 'WebAssembly is definitely the game-changer nobody is talking about enough.', NOW() - INTERVAL 2 HOUR),

(3, 1, 'This is perfect for my students! The file-based approach eliminates so much setup complexity.', NOW() - INTERVAL 20 HOUR),
(3, 2, 'I use SQLite in production for several small to medium projects. It''s surprisingly capable!', NOW() - INTERVAL 18 HOUR),

(5, 1, 'As a professor, I can confirm that well-commented code makes grading so much easier.', NOW() - INTERVAL 5 HOUR),
(5, 2, 'The point about "why" not "what" is crucial. Code should be self-documenting for the "what".', NOW() - INTERVAL 4 HOUR),
(5, 3, 'I''d add that comments should explain the business logic, not the programming logic.', NOW() - INTERVAL 3 HOUR),

(6, 3, 'Clear and concise explanation. This would be great for our onboarding documentation.', NOW() - INTERVAL 1 DAY),
(6, 4, 'Missing discussion about GraphQL as an alternative. Otherwise, good basics.', NOW() - INTERVAL 20 HOUR),

(7, 1, 'I always tell my students: Flexbox for 1D layouts, Grid for 2D. Simple rule that works 90% of the time.', NOW() - INTERVAL 7 HOUR),
(7, 4, 'The interactive examples in this article are fantastic for visual learners!', NOW() - INTERVAL 6 HOUR);
