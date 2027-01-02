CREATE TABLE IF NOT EXISTS customers (
    customer_id VARCHAR(10) PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active'
);

INSERT INTO customers
(customer_id, customer_name, email, phone, status)
VALUES
('C001', 'Rahim Ahmed', 'rahim@example.com', '01712345678', 'Active'),
('C002', 'Nusrat Jahan', 'nusrat@example.com', '01812345678', 'Active'),
('C003', 'Tanvir Hasan', 'tanvir@example.com', '01912345678', 'Inactive'),
('C004', 'Samia Islam', 'samia@example.com', '01612345678', 'Active'),
('C005', 'Mahmud Karim', 'mahmud@example.com', '01512345678', 'Inactive'),
('C006', 'Faria Chowdhury', 'faria@example.com', '01798765432', 'Active'),
('C007', 'Arif Hossain', 'arif@example.com', '01898765432', 'Active'),
('C008', 'Mehjabin Akter', 'mehjabin@example.com', '01998765432', 'Inactive'),
('C009', 'Shakib Rahman', 'shakib@example.com', '01698765432', 'Active'),
('C010', 'Jannatul Ferdous', 'jannatul@example.com', '01398765432', 'Active');