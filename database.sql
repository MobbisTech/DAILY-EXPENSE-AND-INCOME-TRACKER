
CREATE DATABASE IF NOT EXISTS finance_tracker;
USE finance_tracker;

CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_name VARCHAR(150) NOT NULL,
    account_type ENUM('Cash','Bank','Mobile Money','Wallet','Other') NOT NULL DEFAULT 'Bank',
    opening_balance DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO accounts (account_name, account_type, opening_balance) VALUES
('Cash in Hand', 'Cash', 0.00),
('Main Bank Account', 'Bank', 0.00),
('Mobile Money Wallet', 'Mobile Money', 0.00);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(150) NOT NULL UNIQUE,
    category_type ENUM('Income','Expense','Both') NOT NULL DEFAULT 'Both',
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (category_name, category_type) VALUES
('Salary','Income'),
('Business Sales','Income'),
('Commission','Income'),
('Bonus','Income'),
('Interest','Income'),
('Gift Received','Income'),
('School Fees Income','Income'),
('Rent Income','Income'),
('Investment Return','Income'),
('Other Income','Income'),

('Food','Expense'),
('Transport','Expense'),
('Fuel','Expense'),
('Electricity Bill','Expense'),
('Water Bill','Expense'),
('Internet','Expense'),
('Airtime','Expense'),
('Medical','Expense'),
('Pharmacy','Expense'),
('Shopping','Expense'),
('Clothing','Expense'),
('School Expense','Expense'),
('Office Supplies','Expense'),
('Repairs & Maintenance','Expense'),
('House Rent','Expense'),
('Loan','Expense'),
('Family Support','Expense'),
('Entertainment','Expense'),
('Travel','Expense'),
('Insurance','Expense'),
('Tax','Expense'),
('Donation','Expense'),
('Other Expense','Expense');

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_type ENUM('Income','Expense') NOT NULL,
    category_id INT NOT NULL,
    account_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    description TEXT NULL,
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_transaction_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_transaction_account FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE RESTRICT ON UPDATE CASCADE
);