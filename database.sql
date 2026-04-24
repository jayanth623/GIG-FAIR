-- ============================================================
--  GIG-FAIR Platform Database Schema
--  MySQL 8.0+ | Apache/XAMPP | PHP 8.2
-- ============================================================

CREATE DATABASE IF NOT EXISTS gig_fair CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gig_fair;

-- Users table (both workers and employers)
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    email       VARCHAR(160) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('worker','employer') NOT NULL DEFAULT 'worker',
    avatar      VARCHAR(255) DEFAULT NULL,
    phone       VARCHAR(20)  DEFAULT NULL,
    city        VARCHAR(80)  DEFAULT NULL,
    state       VARCHAR(80)  DEFAULT NULL,
    bio         TEXT         DEFAULT NULL,
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Worker profiles
CREATE TABLE IF NOT EXISTS worker_profiles (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL UNIQUE,
    category        VARCHAR(80)  NOT NULL,
    skills          TEXT         DEFAULT NULL,
    experience_yrs  TINYINT      DEFAULT 0,
    hourly_rate     DECIMAL(8,2) DEFAULT NULL,
    daily_rate      DECIMAL(8,2) DEFAULT NULL,
    availability    ENUM('available','busy','unavailable') NOT NULL DEFAULT 'available',
    rating          DECIMAL(3,2) DEFAULT 0.00,
    total_reviews   INT          DEFAULT 0,
    total_jobs      INT          DEFAULT 0,
    languages       VARCHAR(255) DEFAULT 'English',
    address         TEXT         DEFAULT NULL,
    latitude        DECIMAL(10,7) DEFAULT NULL,
    longitude       DECIMAL(10,7) DEFAULT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Portfolio items
CREATE TABLE IF NOT EXISTS portfolio_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    worker_id   INT NOT NULL,
    title       VARCHAR(160) NOT NULL,
    description TEXT         DEFAULT NULL,
    image       VARCHAR(255) DEFAULT NULL,
    job_date    DATE         DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Job categories
CREATE TABLE IF NOT EXISTS job_categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(80)  NOT NULL,
    name_ta     VARCHAR(80)  DEFAULT NULL,
    name_hi     VARCHAR(80)  DEFAULT NULL,
    icon        VARCHAR(50)  DEFAULT NULL,
    avg_wage    DECIMAL(8,2) DEFAULT NULL,
    description TEXT         DEFAULT NULL
) ENGINE=InnoDB;

-- Seed job categories
INSERT INTO job_categories (name, name_ta, name_hi, icon, avg_wage, description) VALUES
('Electrician',  'மின்சாரமிஸ்தி',  'इलेक्ट्रीशियन',  'bolt',         700.00, 'Electrical installation and repair'),
('Plumber',      'குழாய் வேலை',     'प्लंबर',          'water_drop',   650.00, 'Plumbing and pipe fitting'),
('Painter',      'பெயிண்டர்',       'पेंटर',            'format_paint', 600.00, 'Interior and exterior painting'),
('Carpenter',    'தச்சர்',          'बढ़ई',             'handyman',     750.00, 'Furniture and woodwork'),
('Driver',       'டிரைவர்',         'ड्राइवर',          'directions_car',800.00, 'Vehicle driving services'),
('Maid',         'வீட்டு வேலை',    'घरेलू कामगार',     'cleaning_services',500.00, 'House cleaning and domestic work'),
('Mason',        'கொத்தனார்',       'राजमिस्त्री',       'construction', 800.00, 'Brick and concrete work'),
('Welder',       'வெல்டர்',         'वेल्डर',            'fire',         900.00, 'Metal welding and fabrication'),
('AC Technician','AC தொழில்நுட்பர்', 'AC तकनीशियन',     'ac_unit',      1000.00,'Air conditioning installation and repair'),
('Cook',         'சமையல்காரர்',     'रसोइया',           'restaurant',   600.00, 'Cooking and food preparation');

-- Jobs table
CREATE TABLE IF NOT EXISTS jobs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    employer_id     INT NOT NULL,
    category_id     INT NOT NULL,
    title           VARCHAR(200) NOT NULL,
    description     TEXT         NOT NULL,
    location        VARCHAR(160) NOT NULL,
    city            VARCHAR(80)  NOT NULL,
    budget_min      DECIMAL(10,2) DEFAULT NULL,
    budget_max      DECIMAL(10,2) DEFAULT NULL,
    job_type        ENUM('full_time','part_time','one_time','contract') DEFAULT 'one_time',
    status          ENUM('open','in_progress','completed','cancelled') DEFAULT 'open',
    employer_phone  VARCHAR(20)   DEFAULT NULL,
    employer_image  VARCHAR(255)  DEFAULT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id)  REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id)  REFERENCES job_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Job applications
CREATE TABLE IF NOT EXISTS applications (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    job_id      INT NOT NULL,
    worker_id   INT NOT NULL,
    cover_note  TEXT         DEFAULT NULL,
    status      ENUM('pending','accepted','rejected','withdrawn') DEFAULT 'pending',
    applied_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_application (job_id, worker_id),
    FOREIGN KEY (job_id)    REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Ratings & Reviews
CREATE TABLE IF NOT EXISTS reviews (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    job_id      INT NOT NULL,
    reviewer_id INT NOT NULL,
    worker_id   INT NOT NULL,
    rating      TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment     TEXT    DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_review (job_id, reviewer_id),
    FOREIGN KEY (job_id)       REFERENCES jobs(id)  ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id)  REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id)    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Messages / Chat
CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    sender_id   INT NOT NULL,
    receiver_id INT NOT NULL,
    job_id      INT DEFAULT NULL,
    message     TEXT NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id)      REFERENCES jobs(id)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- Notifications
CREATE TABLE IF NOT EXISTS notifications (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    type        ENUM('job_alert','message','hiring','review','system') DEFAULT 'system',
    title       VARCHAR(200) NOT NULL,
    body        TEXT         DEFAULT NULL,
    link        VARCHAR(255) DEFAULT NULL,
    is_read     TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sessions (server-side)
CREATE TABLE IF NOT EXISTS sessions (
    id          VARCHAR(64) PRIMARY KEY,
    user_id     INT NOT NULL,
    ip_address  VARCHAR(45) DEFAULT NULL,
    user_agent  TEXT        DEFAULT NULL,
    last_active DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    expires_at  DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Indexes for performance
CREATE INDEX idx_jobs_city       ON jobs(city);
CREATE INDEX idx_jobs_status     ON jobs(status);
CREATE INDEX idx_jobs_category   ON jobs(category_id);
CREATE INDEX idx_worker_category ON worker_profiles(category);
CREATE INDEX idx_worker_avail    ON worker_profiles(availability);
CREATE INDEX idx_msgs_receiver   ON messages(receiver_id, is_read);
CREATE INDEX idx_notif_user      ON notifications(user_id, is_read);
