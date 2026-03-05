-- 1. Create the Database (if you haven't already)
CREATE DATABASE IF NOT EXISTS hiraya_db;
USE hiraya_db;

-- 2. Create the Users Table
-- This matches the columns used in your Login and Signup PHP files.
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,      -- Unique ID for every user
    fullname VARCHAR(100) NOT NULL,             -- User's name
    email VARCHAR(100) NOT NULL UNIQUE,         -- Email must be unique
    password VARCHAR(255) NOT NULL,             -- Hashed password (long length for security)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Records when they joined
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;