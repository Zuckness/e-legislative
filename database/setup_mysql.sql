-- Electronic Legislative System Database Setup
-- Run this script in MySQL to create the database and user

-- Create database
CREATE DATABASE IF NOT EXISTS e_legislative CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user (optional - you can use root or existing user)
-- CREATE USER 'legislative_user'@'localhost' IDENTIFIED BY 'your_secure_password';
-- GRANT ALL PRIVILEGES ON e_legislative.* TO 'legislative_user'@'localhost';
-- FLUSH PRIVILEGES;

-- Use the database
USE e_legislative;

-- The Laravel migrations will create all the tables automatically
-- Just run: php artisan migrate --seed

-- Optional: Show database info
SELECT 'Database e_legislative created successfully!' as message;