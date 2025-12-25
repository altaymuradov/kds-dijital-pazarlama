-- Create Database (if not exists)
CREATE DATABASE IF NOT EXISTS kds_dijital_pazarlama;
USE kds_dijital_pazarlama;

-- Platforms Table
CREATE TABLE IF NOT EXISTS platforms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Placements Table (e.g. Stories, Reels, Feed)
CREATE TABLE IF NOT EXISTS placements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform_id INT NOT NULL,
    name VARCHAR(50) NOT NULL, -- e.g. 'Instagram Stories'
    type VARCHAR(20) DEFAULT 'feed', -- image/video/story
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (platform_id) REFERENCES platforms(id)
) ENGINE=InnoDB;

-- Cities Table (Turkish Iller)
CREATE TABLE IF NOT EXISTS cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    plate_code INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Demographics Table
CREATE TABLE IF NOT EXISTS demographics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    age_range VARCHAR(50) NOT NULL, -- e.g., '18-24'
    gender ENUM('All', 'Male', 'Female') DEFAULT 'All',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Campaigns Table
CREATE TABLE IF NOT EXISTS campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform_id INT NOT NULL,
    city_id INT, -- Specific city targeting
    demographic_id INT, -- Specific audience targeting
    name VARCHAR(100) NOT NULL,
    budget DECIMAL(10, 2) NOT NULL,
    start_date DATE,
    end_date DATE,
    status ENUM('active', 'paused', 'completed') DEFAULT 'active',
    total_spend DECIMAL(15, 2) DEFAULT 0.00,
    total_impressions INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (platform_id) REFERENCES platforms(id),
    FOREIGN KEY (city_id) REFERENCES cities(id),
    FOREIGN KEY (demographic_id) REFERENCES demographics(id)
) ENGINE=InnoDB;

-- Ads Table
CREATE TABLE IF NOT EXISTS ads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT NOT NULL,
    placement_id INT, -- Specific placement (e.g. only Reels)
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50), 
    status ENUM('active', 'paused') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id),
    FOREIGN KEY (placement_id) REFERENCES placements(id)
) ENGINE=InnoDB;

-- Daily Metrics Table
CREATE TABLE IF NOT EXISTS daily_metrics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_id INT NOT NULL,
    date DATE NOT NULL,
    impressions INT DEFAULT 0,
    clicks INT DEFAULT 0,
    add_to_cart INT DEFAULT 0,
    spend DECIMAL(10, 2) DEFAULT 0.00,
    conversions INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ad_id) REFERENCES ads(id)
) ENGINE=InnoDB;

-- TRIGGER: Auto-update Campaign Totals
DELIMITER //

DROP TRIGGER IF EXISTS after_metric_insert;
CREATE TRIGGER after_metric_insert
AFTER INSERT ON daily_metrics
FOR EACH ROW
BEGIN
    UPDATE campaigns c
    JOIN ads a ON c.id = a.campaign_id
    SET 
        c.total_spend = c.total_spend + NEW.spend,
        c.total_impressions = c.total_impressions + NEW.impressions
    WHERE a.id = NEW.ad_id;
END //

DELIMITER ;

-- Insert Default Platforms
INSERT INTO platforms (name) VALUES 
('Facebook'), 
('Instagram'), 
('Google Ads'), 
('LinkedIn'),
('TikTok'),
('X (Twitter)'),
('Pinterest'),
('Snapchat');
