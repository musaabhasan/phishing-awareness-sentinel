<?php

declare(strict_types=1);

namespace Sentinel;

final class LevelingService
{
    /**
     * @param array<string, mixed> $participant
     * @return array<string, mixed>
     */
    public function recommendation(array $participant): array
    {
        $rate = (float) ($participant['detection_rate'] ?? 0);
        $avgMinutes = (float) ($participant['avg_report_minutes'] ?? 999);
        $current = (int) ($participant['investigator_level'] ?? 1);

        $eligible = $rate >= 85 && $avgMinutes <= 60;
        $target = $eligible ? min(7, $current + 1) : max(1, $current - ($rate < 50 ? 1 : 0));

        return [
            'eligible_for_promotion' => $eligible,
            'current_level' => $current,
            'recommended_level' => $target,
            'reason' => $eligible
                ? '90-day performance supports increased simulation complexity.'
                : 'Keep current difficulty until rapid reporting and indicator accuracy improve.',
        ];
    }
}
