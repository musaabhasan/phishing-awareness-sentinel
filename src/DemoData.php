<?php

declare(strict_types=1);

namespace Sentinel;

final class DemoData
{
    /**
     * @return array<string, mixed>
     */
    public static function dashboard(): array
    {
        return [
            'program' => [
                'name' => 'Operation Signal Lantern',
                'status' => 'demo',
                'residency_region' => Config::get('DATA_RESIDENCY_REGION', 'UAE'),
                'cadence_policy' => 'Maximum two simulations per user per month',
            ],
            'metrics' => [
                'participants' => 1280,
                'active_missions' => 6,
                'detection_rate' => 82.4,
                'fast_reports' => 491,
            ],
            'departments' => [
                ['department' => 'Finance', 'score' => 940, 'report_rate' => 88, 'avg_minutes' => 27],
                ['department' => 'Academic Affairs', 'score' => 910, 'report_rate' => 86, 'avg_minutes' => 31],
                ['department' => 'IT Services', 'score' => 875, 'report_rate' => 84, 'avg_minutes' => 24],
                ['department' => 'HR', 'score' => 802, 'report_rate' => 79, 'avg_minutes' => 43],
            ],
            'investigators' => [
                ['display_name' => 'Investigator A-17', 'department' => 'Finance', 'investigator_level' => 5, 'detection_rate' => 96, 'avg_report_minutes' => 18, 'recovery_status' => 'complete'],
                ['display_name' => 'Investigator B-04', 'department' => 'IT Services', 'investigator_level' => 4, 'detection_rate' => 93, 'avg_report_minutes' => 21, 'recovery_status' => 'complete'],
                ['display_name' => 'Investigator C-29', 'department' => 'Academic Affairs', 'investigator_level' => 4, 'detection_rate' => 91, 'avg_report_minutes' => 26, 'recovery_status' => 'complete'],
            ],
            'missions' => [
                ['title' => 'The Vendor Invoice Cipher', 'difficulty_tier' => 3, 'status' => 'running', 'launch_at' => '2026-05-09 09:00:00', 'success_metric' => 'Report within 60 minutes and identify invoice-domain mismatch'],
                ['title' => 'The Calendar Invite Switch', 'difficulty_tier' => 2, 'status' => 'scheduled', 'launch_at' => '2026-05-12 10:30:00', 'success_metric' => 'Hover before click and report suspicious sender'],
                ['title' => 'The Encrypted Attachment Trail', 'difficulty_tier' => 4, 'status' => 'scheduled', 'launch_at' => '2026-05-16 11:00:00', 'success_metric' => 'Avoid attachment and report payload lure'],
            ],
            'quests' => [
                ['title' => 'Spot the Domain Swap', 'risk_theme' => 'lookalike-domain', 'duration_minutes' => 4, 'outcome' => 'Recognize sender-domain mismatch'],
                ['title' => 'Attachment Hygiene Drill', 'risk_theme' => 'attachment', 'duration_minutes' => 5, 'outcome' => 'Inspect file extension and source context'],
                ['title' => 'MFA Fatigue Recovery', 'risk_theme' => 'credential', 'duration_minutes' => 6, 'outcome' => 'Escalate unexpected MFA prompts'],
            ],
            'signals' => [
                ['event_type' => 'hover', 'metadata_json' => '{"indicator":"lookalike-domain"}', 'created_at' => '2026-05-09 09:18:00'],
                ['event_type' => 'report', 'metadata_json' => '{"indicator_count":4}', 'created_at' => '2026-05-09 09:22:00'],
                ['event_type' => 'attachment_preview', 'metadata_json' => '{"file":"policy_update.pdf"}', 'created_at' => '2026-05-09 09:30:00'],
            ],
        ];
    }
}
