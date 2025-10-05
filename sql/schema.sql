CREATE DATABASE bpf;
USE bpf;

-- Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('player','club') NOT NULL,
    verified_email TINYINT DEFAULT 0,
    verified_whatsapp TINYINT DEFAULT 0,
    approved TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Clubs
CREATE TABLE clubs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(150),
    logo VARCHAR(255),
    social_links JSON,
    manager_name VARCHAR(100),
    manager_whatsapp VARCHAR(20),
    captain_name VARCHAR(100),
    captain_whatsapp VARCHAR(20),
    vice_captain_name VARCHAR(100),
    vice_captain_whatsapp VARCHAR(20),
    players_json JSON,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Rankings
CREATE TABLE rankings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT,
    points INT DEFAULT 0,
    wins INT DEFAULT 0,
    draws INT DEFAULT 0,
    losses INT DEFAULT 0,
    goals_for INT DEFAULT 0,
    goals_against INT DEFAULT 0,
    FOREIGN KEY (club_id) REFERENCES clubs(id)
);

-- Tournaments
CREATE TABLE tournaments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Fixtures
CREATE TABLE fixtures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tournament_id INT,
    club1_id INT,
    club2_id INT,
    match_date DATETIME,
    status ENUM('pending','completed') DEFAULT 'pending',
    FOREIGN KEY (tournament_id) REFERENCES tournaments(id)
);

-- Fixture Scores
CREATE TABLE fixture_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fixture_id INT,
    club_id INT,
    score INT,
    approved TINYINT DEFAULT 0,
    FOREIGN KEY (fixture_id) REFERENCES fixtures(id)
);

-- News
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    body TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- News table (if not created)
CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  content TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  author_id INT DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Ensure tournaments have slug column
ALTER TABLE tournaments ADD COLUMN IF NOT EXISTS slug VARCHAR(255) NULL;
-- If column added, populate slug for existing rows:
-- UPDATE tournaments SET slug = LOWER(REPLACE(name, ' ', '-')) WHERE slug IS NULL;

