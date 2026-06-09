CREATE DATABASE IF NOT EXISTS communityconnect;
USE communityconnect;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- =========================================
-- 1. USERS
-- =========================================
CREATE TABLE users (
  id INT(11) NOT NULL AUTO_INCREMENT,
  email VARCHAR(100),
  password VARCHAR(255),
  role ENUM('user','admin') DEFAULT 'user',
  profile_picture VARCHAR(255),
  firstName VARCHAR(100),
  lastName VARCHAR(100),
  phone VARCHAR(20),
  gender VARCHAR(10),
  age INT(11),
  address TEXT,
  occupation VARCHAR(100),
  theme VARCHAR(10) DEFAULT 'light',
  PRIMARY KEY (id),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 2. SERVICES
-- =========================================
CREATE TABLE services (
  id            INT(11)      NOT NULL AUTO_INCREMENT,
  title         VARCHAR(100) NOT NULL,
  description   TEXT,
  event_date    DATE,
  location      VARCHAR(100),
  participants  INT          DEFAULT 0,
  start_time    TIME,
  end_time      TIME,
  slots_available   INT          DEFAULT 0,
  category      VARCHAR(50),
  image         VARCHAR(255),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 3. JOIN REQUESTS
-- =========================================
CREATE TABLE join_requests (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11) NOT NULL,
  service_id INT(11) NOT NULL,
  firstName VARCHAR(100),
  lastName VARCHAR(100),
  email VARCHAR(150),
  phone VARCHAR(30),
  pax INT DEFAULT 1,
  gender VARCHAR(10),
  age INT(11),
  address TEXT,
  emergency_contact VARCHAR(100),
  occupation VARCHAR(100),
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  KEY service_id (service_id),
  CONSTRAINT fk_jr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_jr_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 4. REQUESTS
-- =========================================
CREATE TABLE requests (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11),
  service_id INT(11),
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  firstName VARCHAR(100),
  lastName VARCHAR(100),
  email VARCHAR(150),
  phone VARCHAR(30),
  pax INT DEFAULT 1,
  gender VARCHAR(20),
  age INT(11),
  address TEXT,
  emergency_contact VARCHAR(100),
  occupation VARCHAR(100),
  PRIMARY KEY (id),
  KEY user_id (user_id),
  KEY service_id (service_id),
  CONSTRAINT fk_req_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_req_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 5. NOTIFICATIONS
-- =========================================
CREATE TABLE notifications (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11),
  title VARCHAR(255),
  message TEXT,
  type VARCHAR(50) DEFAULT 'info',
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 6. ADMIN NOTIFICATIONS
-- =========================================
CREATE TABLE admin_notifications (
  id INT(11) NOT NULL AUTO_INCREMENT,
  admin_id INT(11),
  title VARCHAR(255),
  message TEXT,
  type ENUM('info','success','warning','danger') DEFAULT 'info',
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 7. FEEDBACK
-- =========================================
CREATE TABLE feedback (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11),
  message TEXT,
  type VARCHAR(50),
  rating DECIMAL(2,1),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 8. PASSWORD RESETS
-- =========================================
CREATE TABLE password_resets (
  id INT(11) NOT NULL AUTO_INCREMENT,
  email VARCHAR(255),
  token VARCHAR(255),
  expires_at DATETIME,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 9. SYSTEM SETTINGS
-- =========================================
CREATE TABLE system_settings (
  id INT(11) NOT NULL AUTO_INCREMENT,
  setting_group VARCHAR(50),
  setting_key VARCHAR(100),
  setting_value TEXT,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- 10. USER SETTINGS
-- =========================================
CREATE TABLE user_settings (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11) NOT NULL,
  setting_group VARCHAR(50),
  setting_key VARCHAR(50),
  setting_value VARCHAR(255),
  PRIMARY KEY (id),
  UNIQUE KEY unique_setting (user_id, setting_group, setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;