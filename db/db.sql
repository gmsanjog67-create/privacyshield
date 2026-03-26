CREATE DATABASE IF NOT EXISTS privacy_system;
USE privacy_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    organisation VARCHAR(100) NOT NULL,
    reason_for_use TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- consent_org_experience   = use org name to improve user experience
-- consent_org_private_info = use org private/sensitive information
CREATE TABLE IF NOT EXISTS consents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT NOT NULL,
    consent_analytics        TINYINT(1) DEFAULT 0,
    consent_marketing        TINYINT(1) DEFAULT 0,
    consent_third_party      TINYINT(1) DEFAULT 0,
    consent_org_experience   TINYINT(1) DEFAULT 0,
    consent_org_private_info TINYINT(1) DEFAULT 0,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (submission_id) REFERENCES submissions(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    detail TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- If upgrading an existing database, run these two lines instead:
-- ALTER TABLE consents ADD COLUMN consent_org_experience   TINYINT(1) DEFAULT 0;
-- ALTER TABLE consents ADD COLUMN consent_org_private_info TINYINT(1) DEFAULT 0;