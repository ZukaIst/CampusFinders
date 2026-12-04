
-- Users table

CREATE TABLE IF NOT EXISTS users (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(255) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    reset_token VARCHAR(64) DEFAULT NULL,

    reset_expires DATETIME DEFAULT NULL,

    session_version INT UNSIGNED NOT NULL DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Items table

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

    status ENUM('open', 'resolved')
        NOT NULL DEFAULT 'open',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    INDEX idx_type (type),

    INDEX idx_category (category),

    INDEX idx_status (status)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;