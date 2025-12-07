CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_created_at ON posts (created_at);

INSERT INTO posts (title, body) VALUES
('First Blog Post', 'This is the body of the very first post!'),
('PHP Assessment Tips', 'Its Powerfull dynamic language.');