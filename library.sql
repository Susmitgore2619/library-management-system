-- Create Database
CREATE DATABASE library_db;

-- Use Database
USE library_db;

-- Create Books Table
CREATE TABLE books (
    id INT ("AUTO_INCREMENT")PRIMARY KEY,
    book_name VARCHAR(100) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) DEFAULT NULL,
    status VARCHAR(20) DEFAULT 'Available'
);