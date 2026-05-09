<?php

declare(strict_types=1);

namespace Sentinel;

final class NarrativeEngine
{
    /**
     * @param array<string, mixed> $participant
     * @return array<string, string>
     */
    public function generateBrief(array $participant): array
    {
        $level = max(1, min(7, (int) ($participant['investigator_level'] ?? 1)));
        $theme = $level >= 5 ? 'multi-stage vendor compromise' : ($level >= 3 ? 'payment redirection attempt' : 'sender identity mismatch');
        $clues = [
            'Sender domain differs by one character from the trusted vendor record.',
            'The requested action bypasses the normal approval workflow.',
            'The attachment is harmless in this simulation but should be treated as untrusted.',
            'The message asks for urgency before verification.',
        ];

        return [
            'case_name' => 'Case File L-' . str_pad((string) $level, 2, '0', STR_PAD_LEFT),
            'subject' => 'Investigation Brief: ' . ucwords($theme),
            'body' => 'You are assigned as Cyber Investigator level ' . $level . '. Review the simulated message, identify the strongest indicators, and report through the approved channel. This platform never asks for real passwords or payment data.',
            'clues' => implode("\n", array_slice($clues, 0, min($level + 1, count($clues)))),
        ];
    }
}
