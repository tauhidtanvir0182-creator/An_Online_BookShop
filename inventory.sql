USE booknest;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id VARCHAR(10) NOT NULL UNIQUE,
    book_name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    total_stock INT NOT NULL,
    available_stock INT NOT NULL
);

INSERT INTO books (book_id, book_name, category, total_stock, available_stock)
VALUES
('B001', 'HTML and CSS', 'Web Development', 25, 18),
('B002', 'Python Programming', 'Programming', 15, 3),
('B003', 'Database Systems', 'Computer Science', 20, 0),
('B004', 'Java Programming', 'Programming', 30, 12),
('B005', 'Data Structures', 'Computer Science', 18, 5),
('B006', 'Artificial Intelligence', 'Technology', 22, 14),
('B007', 'Machine Learning', 'Technology', 16, 2),
('B008', 'Operating Systems', 'Computer Science', 12, 0),
('B009', 'Introduction to Networking', 'Networking', 24, 9),
('B010', 'Software Engineering', 'Software Development', 10, 4);