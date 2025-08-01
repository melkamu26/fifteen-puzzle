-- 1) Create the database (if not already)
CREATE DATABASE IF NOT EXISTS fifteen_puzzle
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE fifteen_puzzle;

-- 2) Create or reset the user 'mgbere2'@'localhost'
--    (set its MySQL password to 'mgebre2')
CREATE USER IF NOT EXISTS 'mgbere2'@'localhost'
  IDENTIFIED BY 'mgebre2';
ALTER USER 'mgbere2'@'localhost'
  IDENTIFIED BY 'mgebre2';

-- 3) Grant the necessary privileges
GRANT ALL PRIVILEGES
  ON fifteen_puzzle.*
  TO 'mgbere2'@'localhost';
FLUSH PRIVILEGES;

-- 4) Create tables (if you haven’t already)
--    users table
CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  role ENUM('player','admin') NOT NULL DEFAULT 'player',
  registration_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login DATETIME
);

--    game_stats table
CREATE TABLE IF NOT EXISTS game_stats (
  stat_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  puzzle_size VARCHAR(10) NOT NULL,
  time_taken_seconds INT NOT NULL,
  moves_count INT NOT NULL,
  background_image_id INT,
  win_status BOOLEAN NOT NULL,
  game_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE
);

--    background_images table
CREATE TABLE IF NOT EXISTS background_images (
  image_id INT AUTO_INCREMENT PRIMARY KEY,
  image_name VARCHAR(100) NOT NULL,
  image_url VARCHAR(255) NOT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  uploaded_by_user_id INT,
  FOREIGN KEY (uploaded_by_user_id) REFERENCES users(user_id)
    ON DELETE SET NULL
);
