CREATE TABLE IF NOT EXISTS programs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'draft',
    residency_region VARCHAR(80) NOT NULL,
    cadence_policy VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS participants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_ref_hash CHAR(64) NOT NULL UNIQUE,
    display_name VARCHAR(120) NOT NULL,
    department VARCHAR(120) NOT NULL,
    investigator_level TINYINT UNSIGNED NOT NULL DEFAULT 1,
    mfa_required BOOLEAN NOT NULL DEFAULT TRUE,
    active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS simulation_missions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    story_arc VARCHAR(180) NOT NULL,
    difficulty_tier TINYINT UNSIGNED NOT NULL,
    tracking_token VARCHAR(80) NOT NULL UNIQUE,
    status VARCHAR(40) NOT NULL,
    launch_at DATETIME NOT NULL,
    success_metric VARCHAR(255) NOT NULL,
    harmless_payload_label VARCHAR(120) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status_launch (status, launch_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS telemetry_signals (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mission_id BIGINT UNSIGNED NOT NULL,
    participant_id BIGINT UNSIGNED NULL,
    event_type VARCHAR(80) NOT NULL,
    metadata_json JSON NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_telemetry_mission FOREIGN KEY (mission_id) REFERENCES simulation_missions(id) ON DELETE CASCADE,
    CONSTRAINT fk_telemetry_participant FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE SET NULL,
    INDEX idx_telemetry_event (event_type, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mission_id BIGINT UNSIGNED NOT NULL,
    participant_id BIGINT UNSIGNED NULL,
    report_minutes INT UNSIGNED NOT NULL,
    indicator_count TINYINT UNSIGNED NOT NULL,
    bounty_awarded BOOLEAN NOT NULL DEFAULT FALSE,
    reported_at DATETIME NOT NULL,
    CONSTRAINT fk_report_mission FOREIGN KEY (mission_id) REFERENCES simulation_missions(id) ON DELETE CASCADE,
    CONSTRAINT fk_report_participant FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE SET NULL,
    INDEX idx_report_speed (report_minutes, bounty_awarded)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS recovery_quests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    risk_theme VARCHAR(80) NOT NULL,
    duration_minutes TINYINT UNSIGNED NOT NULL,
    outcome VARCHAR(255) NOT NULL,
    active BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS department_scores (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department VARCHAR(120) NOT NULL UNIQUE,
    score INT UNSIGNED NOT NULL,
    report_rate DECIMAL(5,2) NOT NULL,
    avg_minutes DECIMAL(6,2) NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW participant_summary AS
SELECT
    p.id,
    p.display_name,
    p.department,
    p.investigator_level,
    COALESCE(ROUND(AVG(CASE WHEN r.indicator_count >= 2 THEN 100 ELSE 0 END), 1), 0) AS detection_rate,
    COALESCE(ROUND(AVG(r.report_minutes), 1), 0) AS avg_report_minutes,
    CASE WHEN SUM(CASE WHEN r.indicator_count < 2 THEN 1 ELSE 0 END) > 0 THEN 'assigned' ELSE 'complete' END AS recovery_status
FROM participants p
LEFT JOIN reports r ON r.participant_id = p.id
GROUP BY p.id, p.display_name, p.department, p.investigator_level;
