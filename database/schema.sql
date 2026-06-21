-- SCP Foundation database schema

CREATE DATABASE IF NOT EXISTS scp_foundation
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE scp_foundation;

DROP TABLE IF EXISTS scp_subjects;

CREATE TABLE scp_subjects (
    id                      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    scp_number              VARCHAR(20)  NOT NULL,
    object_class            VARCHAR(50)  NOT NULL,
    containment_procedures  TEXT         NOT NULL,
    description             TEXT         NOT NULL,
    image_url               VARCHAR(255) DEFAULT NULL,
    status                  VARCHAR(50)  NOT NULL DEFAULT 'Active',
    created_at              DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at              DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_scp_number (scp_number),
    INDEX idx_object_class (object_class),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
