# Architecture

Phishing Awareness Sentinel is organized around a safe simulation loop: planned mission, participant interaction, report validation, telemetry capture, scoring, level recommendation, recovery quest, and governance review.

## Components

| Component | Responsibility |
| --- | --- |
| Dashboard | Shows program status, mission queue, aggregate department duels, investigator progression, recovery quests, and governance controls |
| Narrative engine | Generates level-aware mission briefs and clue sets without creating real credential-harvesting content |
| Reporting API | Validates simulation tokens and records report speed, indicator count, and bounty eligibility |
| Telemetry API | Records safe interaction signals such as hover, report, attachment-preview, and recovery-completion events |
| MySQL store | Preserves participants, missions, reports, telemetry, recovery quests, and department scores |
| Leveling service | Recommends investigator level changes based on sustained detection performance |
| Governance layer | Defines cadence, attribution, privacy, MFA, data residency, and safe payload constraints |

## Data Flow

```text
Simulation mission
  -> participant receives approved training message
  -> participant hovers, reports, or opens safe landing page
  -> reporting and telemetry APIs write MySQL records
  -> scoring logic awards bounties and updates department aggregates
  -> recovery quests are assigned for missed indicators
  -> admin reviews evidence and adjusts campaign difficulty
```

## Design Principles

- Keep simulations harmless and reversible.
- Use small, purpose-specific APIs instead of broad data access.
- Store attribution privately and publish only aggregate results.
- Separate awareness scoring from disciplinary workflows.
- Treat telemetry as sensitive behavioral data.
- Make every campaign explainable through mission, report, and recovery records.
