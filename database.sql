CREATE DATABASE IF NOT EXISTS booknest;
USE booknest;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'customer'
);

CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL UNIQUE,
    author VARCHAR(100) NOT NULL,
    ISBN VARCHAR(20) NOT NULL DEFAULT '',
    description VARCHAR(1000) NOT NULL DEFAULT '',
    category VARCHAR(50) NOT NULL,
    price INT NOT NULL,
    stock_quantity INT NOT NULL,
    cover_image VARCHAR(255) NOT NULL DEFAULT '',
    added_by INT NOT NULL DEFAULT 1
);

INSERT INTO users (username, email, password_hash, role)
VALUES ('admin', 'admin@example.com', '$2y$10$CPWD/qvR.BtlanF3lNFLBe0XMv8ekioSW.qOGav2ksr00j.gkhBfC', 'admin');

INSERT INTO books (title, author, category, price, stock_quantity, cover_image) VALUES
('Matilda', 'Roald Dahl', 'Fiction', 500, 10, 'https://bookmanager.com/i/m?b=YbuqOsBAiIopnIim5cIhAg'),
('The Adventures of Tintin - Explorers on the Moon', 'Hergé', 'Comics', 400, 5, 'https://i.harperapps.com/hcuk/covers/9781405206280/x400.jpg?ph=harperreach_coming_soon.png'),
('Harry Potter and the Goblet of Fire', 'J. K. Rowling', 'Fantasy', 800, 0, 'https://static.wikia.nocookie.net/harrypotter/images/a/a3/Goblet_of_Fire_New_Cover.jpg/revision/latest?cb=20170109054633'),
('Diary of a Wimpy Kid', 'Jeff Kinney', 'Comedy', 450, 8, 'https://upload.wikimedia.org/wikipedia/en/8/84/Diary_of_a_Wimpy_Kid_book_cover.jpg');
