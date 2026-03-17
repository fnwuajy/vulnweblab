CREATE DATABASE IF NOT EXISTS apikgames_db;
USE apikgames_db;

CREATE TABLE IF NOT EXISTS matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    match_name VARCHAR(100) NOT NULL,
    team1_name VARCHAR(50) NOT NULL,
    team2_name VARCHAR(50) NOT NULL,
    team1_score INT NOT NULL,
    team2_score INT NOT NULL,
    match_date DATETIME NOT NULL,
    status VARCHAR(20) NOT NULL, 
    winner VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sso_token VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO matches (match_name, team1_name, team2_name, team1_score, team2_score, match_date, status, winner) VALUES
('Clash of Titans', 'Team Alpha', 'Team Beta', 2, 1, '2026-03-16 14:00:00', 'finished', 'Team Alpha'),
('Dragon Fury Battle', 'Team Dragon', 'Team Phoenix', 0, 2, '2026-03-16 15:30:00', 'finished', 'Team Phoenix'),
('Shadow Arena Showdown', 'Team Alpha', 'Team Phoenix', 1, 2, '2026-03-17 19:00:00', 'finished', 'Team Phoenix'),
('Ultimate Crown Match', 'Team Phoenix', 'Team Titan', 3, 2, '2026-03-18 20:00:00', 'finished', 'Team Phoenix'),
('Iron Gauntlet Clash', 'Team Titan', 'Team Alpha', 1, 4, '2026-03-19 18:00:00', 'finished', 'Team Alpha');
