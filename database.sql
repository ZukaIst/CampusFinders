/*
    CampusFinders
    File: database.sql
    Branch: main

    PURPOSE:
    Defines the shared MySQL database structure.

    DATABASE NAME:
    campus_finders

    REQUIRED TABLES:

    1. users
       - id
       - name
       - email
       - password
       - created_at

    2. items
       - id
       - user_id
       - name
       - description
       - type
       - category
       - location
       - item_date
       - contact_info
       - status
       - created_at
       - updated_at

    REQUIREMENTS:
    - Each table must have a primary key named id.
    - User email addresses must be unique.
    - Passwords must have enough space to store hashed passwords.
    - The items table must reference the users table using user_id.
    - Each item must belong to a registered user.
    - Report types must be lost or found.
    - Report statuses must be open or resolved.
    - New reports should have an open status by default.

    IMPORTANT:
    - All team members must use the same database structure.
    - Do not rename or add columns without discussing it with the team.
    - Do not include real user information or passwords in this file.
    - Discuss database changes before updating the shared repository.
*/

-- CampusFinders
-- Team 2
-- Database structure

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('lost', 'found') NOT NULL,
    category VARCHAR(50) NOT NULL,
    location VARCHAR(150) NOT NULL,
    item_date DATE NOT NULL,
    contact_info VARCHAR(255) NOT NULL,
    status ENUM('open', 'resolved') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;