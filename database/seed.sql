INSERT INTO programs (name, status, residency_region, cadence_policy)
VALUES ('Operation Signal Lantern', 'active', 'UAE', 'Maximum two simulations per user per month')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO participants (employee_ref_hash, display_name, department, investigator_level)
VALUES
('0a7f4a9e862f4c4d4a1b9b0f5f96f6c8a785b4b0e3f5a21b68b2f5e4d8d67a01', 'Investigator A-17', 'Finance', 5),
('1a7f4a9e862f4c4d4a1b9b0f5f96f6c8a785b4b0e3f5a21b68b2f5e4d8d67a02', 'Investigator B-04', 'IT Services', 4),
('2a7f4a9e862f4c4d4a1b9b0f5f96f6c8a785b4b0e3f5a21b68b2f5e4d8d67a03', 'Investigator C-29', 'Academic Affairs', 4),
('3a7f4a9e862f4c4d4a1b9b0f5f96f6c8a785b4b0e3f5a21b68b2f5e4d8d67a04', 'Investigator D-11', 'HR', 3);

INSERT INTO simulation_missions (title, story_arc, difficulty_tier, tracking_token, status, launch_at, success_metric, harmless_payload_label)
VALUES
('The Vendor Invoice Cipher', 'False invoice mystery', 3, 'demo-vendor-invoice', 'running', '2026-05-09 09:00:00', 'Report within 60 minutes and identify invoice-domain mismatch', 'invoice-preview.pdf'),
('The Calendar Invite Switch', 'Executive calendar lure', 2, 'demo-calendar-switch', 'scheduled', '2026-05-12 10:30:00', 'Hover before click and report suspicious sender', 'calendar-notice.ics'),
('The Encrypted Attachment Trail', 'Attachment hygiene scenario', 4, 'demo-attachment-trail', 'scheduled', '2026-05-16 11:00:00', 'Avoid attachment and report payload lure', 'training-evidence.zip');

INSERT INTO department_scores (department, score, report_rate, avg_minutes)
VALUES
('Finance', 940, 88, 27),
('Academic Affairs', 910, 86, 31),
('IT Services', 875, 84, 24),
('HR', 802, 79, 43);

INSERT INTO recovery_quests (title, risk_theme, duration_minutes, outcome)
VALUES
('Spot the Domain Swap', 'lookalike-domain', 4, 'Recognize sender-domain mismatch'),
('Attachment Hygiene Drill', 'attachment', 5, 'Inspect file extension and source context'),
('MFA Fatigue Recovery', 'credential', 6, 'Escalate unexpected MFA prompts'),
('Urgency Pressure Reset', 'social-engineering', 4, 'Pause and verify urgent payment or HR requests');

INSERT INTO reports (mission_id, participant_id, report_minutes, indicator_count, bounty_awarded, reported_at)
SELECT m.id, p.id, 18, 4, TRUE, '2026-05-09 09:18:00'
FROM simulation_missions m JOIN participants p
WHERE m.tracking_token = 'demo-vendor-invoice' AND p.display_name = 'Investigator A-17';

INSERT INTO telemetry_signals (mission_id, participant_id, event_type, metadata_json, created_at)
SELECT m.id, p.id, 'hover', JSON_OBJECT('indicator', 'lookalike-domain'), '2026-05-09 09:12:00'
FROM simulation_missions m JOIN participants p
WHERE m.tracking_token = 'demo-vendor-invoice' AND p.display_name = 'Investigator A-17';
