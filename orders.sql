CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    order_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Shipped', 'Delivered')
    NOT NULL DEFAULT 'Pending'
);

INSERT INTO orders (order_id, customer_name, order_date, amount, status)
VALUES
(1001, 'Rahim Ahmed', '2026-11-20', 850, 'Pending'),
(1002, 'Nusrat Jahan', '2026-11-20', 1200, 'Confirmed'),
(1003, 'Tanvir Hasan', '2026-11-19', 650, 'Shipped'),
(1004, 'Samia Islam', '2026-11-19', 1500, 'Delivered'),
(1005, 'Fahim Rahman', '2026-11-18', 950, 'Pending'),
(1006, 'Jannat Ara', '2026-11-18', 1100, 'Confirmed'),
(1007, 'Mehedi Hasan', '2026-11-17', 750, 'Shipped'),
(1008, 'Farzana Akter', '2026-11-17', 1350, 'Delivered'),
(1009, 'Arif Hossain', '2026-11-16', 500, 'Pending'),
(1010, 'Sumaiya Noor', '2026-11-16', 1800, 'Delivered');