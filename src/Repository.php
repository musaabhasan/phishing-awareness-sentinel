<?php

declare(strict_types=1);

namespace Sentinel;

use PDO;

final class Repository
{
    public function __construct(private readonly ?PDO $db)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function dashboard(): array
    {
        if ($this->db === null) {
            return DemoData::dashboard();
        }

        return [
            'program' => $this->fetchOne('SELECT * FROM programs ORDER BY id LIMIT 1') ?: DemoData::dashboard()['program'],
            'metrics' => $this->metrics(),
            'departments' => $this->fetchAll('SELECT * FROM department_scores ORDER BY score DESC, department ASC LIMIT 8'),
            'investigators' => $this->fetchAll('SELECT display_name, department, investigator_level, detection_rate, avg_report_minutes, recovery_status FROM participant_summary ORDER BY detection_rate DESC, avg_report_minutes ASC LIMIT 8'),
            'missions' => $this->fetchAll('SELECT * FROM simulation_missions ORDER BY launch_at DESC LIMIT 4'),
            'quests' => $this->fetchAll('SELECT * FROM recovery_quests ORDER BY risk_theme ASC LIMIT 5'),
            'signals' => $this->fetchAll('SELECT * FROM telemetry_signals ORDER BY created_at DESC LIMIT 8'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function metrics(): array
    {
        $participants = (int) ($this->fetchValue('SELECT COUNT(*) FROM participants') ?? 0);
        $activeMissions = (int) ($this->fetchValue("SELECT COUNT(*) FROM simulation_missions WHERE status IN ('scheduled','running')") ?? 0);
        $detectionRate = (float) ($this->fetchValue('SELECT COALESCE(AVG(detection_rate), 0) FROM participant_summary') ?? 0);
        $fastReports = (int) ($this->fetchValue('SELECT COUNT(*) FROM reports WHERE report_minutes <= 60') ?? 0);

        return [
            'participants' => $participants,
            'active_missions' => $activeMissions,
            'detection_rate' => round($detectionRate, 1),
            'fast_reports' => $fastReports,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function recordReport(array $payload): array
    {
        $token = $this->string($payload['simulation_token'] ?? '');
        $indicatorCount = max(0, min(12, (int) ($payload['indicator_count'] ?? 0)));
        $reportedAt = $this->string($payload['reported_at'] ?? gmdate('c'));

        if ($token === '') {
            return ['accepted' => false, 'message' => 'simulation_token is required'];
        }

        if ($this->db === null) {
            return [
                'accepted' => true,
                'demo_mode' => true,
                'bounty_awarded' => $indicatorCount >= 3,
                'message' => 'Demo report accepted. Connect MySQL for persistence.',
            ];
        }

        $mission = $this->fetchOne('SELECT id, launch_at FROM simulation_missions WHERE tracking_token = ?', [$token]);
        if ($mission === null) {
            return ['accepted' => false, 'message' => 'Unknown simulation token'];
        }

        $launch = strtotime((string) $mission['launch_at']) ?: time();
        $report = strtotime($reportedAt) ?: time();
        $minutes = max(0, (int) round(($report - $launch) / 60));
        $bounty = $minutes <= (int) Config::get('REPORT_BOUNTY_WINDOW_MINUTES', '60') && $indicatorCount >= 2;

        $stmt = $this->db->prepare('INSERT INTO reports (mission_id, participant_id, report_minutes, indicator_count, bounty_awarded, reported_at) VALUES (?, NULL, ?, ?, ?, ?)');
        $stmt->execute([(int) $mission['id'], $minutes, $indicatorCount, $bounty ? 1 : 0, gmdate('Y-m-d H:i:s', $report)]);

        return [
            'accepted' => true,
            'report_minutes' => $minutes,
            'bounty_awarded' => $bounty,
            'message' => $bounty ? 'Rapid report bounty awarded.' : 'Report recorded for scoring.',
        ];
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function recordTelemetry(array $payload): array
    {
        $token = $this->string($payload['simulation_token'] ?? '');
        $event = $this->string($payload['event_type'] ?? '');
        $metadata = json_encode($payload['metadata'] ?? [], JSON_THROW_ON_ERROR);

        if ($token === '' || $event === '') {
            return ['accepted' => false, 'message' => 'simulation_token and event_type are required'];
        }

        if ($this->db === null) {
            return ['accepted' => true, 'demo_mode' => true, 'message' => 'Telemetry accepted in demo mode.'];
        }

        $mission = $this->fetchOne('SELECT id FROM simulation_missions WHERE tracking_token = ?', [$token]);
        if ($mission === null) {
            return ['accepted' => false, 'message' => 'Unknown simulation token'];
        }

        $stmt = $this->db->prepare('INSERT INTO telemetry_signals (mission_id, participant_id, event_type, metadata_json, created_at) VALUES (?, NULL, ?, ?, UTC_TIMESTAMP())');
        $stmt->execute([(int) $mission['id'], $event, $metadata]);

        return ['accepted' => true, 'message' => 'Telemetry recorded.'];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db?->prepare($sql);
        $stmt?->execute($params);
        $row = $stmt?->fetch();

        return is_array($row) ? $row : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->db?->prepare($sql);
        $stmt?->execute($params);
        $rows = $stmt?->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    private function fetchValue(string $sql): mixed
    {
        $stmt = $this->db?->query($sql);

        return $stmt?->fetchColumn();
    }

    private function string(mixed $value): string
    {
        return trim(is_scalar($value) ? (string) $value : '');
    }
}
