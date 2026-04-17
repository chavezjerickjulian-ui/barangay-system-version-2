-- Barangay Legislative and Civic Issue Monitoring Database Schema

CREATE DATABASE IF NOT EXISTS barangay_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barangay_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('resident','official','admin') NOT NULL DEFAULT 'resident',
    committee VARCHAR(100) DEFAULT NULL,
    residency_verified TINYINT(1) DEFAULT 0,
    address VARCHAR(255) DEFAULT NULL,
    identification VARCHAR(255) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS legislation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(250) NOT NULL,
    type ENUM('Ordinance', 'Resolution') NOT NULL DEFAULT 'Ordinance',
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(100) DEFAULT 'Active',
    published_date DATE NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS civic_issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(250) NOT NULL,
    issue_type VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    photo_path VARCHAR(255) DEFAULT NULL,
    status ENUM('Open', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Open',
    assigned_committee VARCHAR(100) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample data can be inserted here for prototype testing.

-- Insert sample users
INSERT INTO users (full_name, email, password_hash, role, committee, residency_verified, address, identification, created_at) VALUES
('Juan Dela Cruz', 'juan.delacruz@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'resident', NULL, 1, 'Purok 3, Sample Barangay', 'PhilSys ID', '2024-01-15 10:00:00'),
('Maria Santos', 'maria.santos@barangay.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'official', 'All committees', 1, NULL, NULL, '2023-12-01 09:00:00'),
('Pedro Bautista', 'pedro.bautista@barangay.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, NULL, NULL, '2023-11-01 08:00:00'),
('Ana Reyes', 'ana.reyes@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'resident', NULL, 1, 'Sitio 5, Sample Barangay', 'Voter\'s ID', '2024-02-10 11:00:00'),
('Roberto Cruz', 'roberto.cruz@barangay.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'official', 'Infrastructure', 1, NULL, NULL, '2023-12-15 10:00:00'),
('Luz Peralta', 'luz.peralta@barangay.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'official', 'Health', 1, NULL, NULL, '2024-01-01 09:00:00'),
('Carina Flores', 'carina.flores@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'resident', NULL, 0, 'Purok 5, Sample Barangay', 'PhilSys ID', '2025-04-12 14:00:00'),
('Ronald Tan', 'ronald.tan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'resident', NULL, 0, 'Sitio 2, Sample Barangay', 'Voter\'s ID', '2025-04-11 13:00:00'),
('Shiela Mendoza', 'shiela.mendoza@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'resident', NULL, 0, 'Purok 1, Sample Barangay', 'Barangay ID', '2025-04-10 12:00:00'),
('Rey Gomez', 'rey.gomez@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'resident', NULL, 1, 'Purok 5, Sample Barangay', 'PhilSys ID', '2024-03-20 15:00:00');

-- Insert sample legislation
INSERT INTO legislation (title, type, category, description, status, published_date, created_at) VALUES
('Waste Segregation Compliance Ordinance', 'Ordinance', 'Environment', 'Mandates proper waste segregation in all households within the barangay, imposing penalties for non-compliance.', 'Active', '2025-03-15', '2025-03-15 10:00:00'),
('Resolution on Community Health Programs', 'Resolution', 'Health', 'Endorsing the expansion of free medical consultation services every first Saturday of the month.', 'Active', '2025-02-28', '2025-02-28 11:00:00'),
('Curfew Hours for Minors Ordinance', 'Ordinance', 'Peace & Order', 'Sets curfew hours for minors aged below 18 from 10:00 PM to 5:00 AM unless accompanied by a parent or guardian.', 'Active', '2025-01-20', '2025-01-20 09:00:00'),
('Resolution Supporting Anti-Plastic Campaign', 'Resolution', 'Environment', 'Supports the city-wide anti-single-use plastic initiative and directs all barangay stores to comply.', 'Active', '2024-11-05', '2024-11-05 14:00:00'),
('Barangay Livelihood Support Program', 'Ordinance', 'Livelihood', 'Establishes a seed-funding program for micro-enterprise development among qualified barangay residents.', 'Active', '2024-09-12', '2024-09-12 16:00:00'),
('Ordinance on Barangay Elections', 'Ordinance', 'Governance', 'Regulates the conduct of barangay elections and voting procedures.', 'Active', '2024-07-01', '2024-07-01 12:00:00');

-- Insert sample civic issues
INSERT INTO civic_issues (user_id, title, issue_type, location, description, photo_path, status, assigned_committee, created_at, updated_at) VALUES
(1, 'Pothole on Purok 3 road', 'Infrastructure', 'Purok 3, near barangay road junction', 'Large pothole causing traffic hazards and potential vehicle damage.', NULL, 'In Progress', 'Infrastructure', '2025-04-08 10:00:00', '2025-04-12 14:00:00'),
(1, 'Broken streetlight near Sitio 5', 'Infrastructure', 'Sitio 5, Sample Barangay', 'Streetlight has been out for weeks, affecting safety at night.', NULL, 'Open', NULL, '2025-04-03 09:00:00', '2025-04-03 09:00:00'),
(1, 'Illegal dumping behind covered court', 'Waste Management', 'Behind covered court, Purok 2', 'Residents dumping waste illegally, causing odor and health issues.', NULL, 'Resolved', 'Environment', '2025-03-22 11:00:00', '2025-04-01 16:00:00'),
(1, 'Noise disturbance Purok 6 nightly', 'Peace and Order', 'Purok 6, Sample Barangay', 'Loud music from a nearby establishment disturbing residents.', NULL, 'Resolved', 'Peace & Order', '2025-03-10 20:00:00', '2025-03-18 10:00:00'),
(4, 'Illegal vendor blocking road', 'Peace and Order', 'Main road, Purok 4', 'Vendor setting up stall in the middle of the road, blocking traffic.', NULL, 'Open', NULL, '2025-04-05 08:00:00', '2025-04-05 08:00:00'),
(10, 'Clogged drainage Purok 5', 'Infrastructure', 'Purok 5, drainage canal', 'Drainage is clogged, causing flooding during rains.', NULL, 'Open', NULL, '2025-04-10 12:00:00', '2025-04-10 12:00:00');
