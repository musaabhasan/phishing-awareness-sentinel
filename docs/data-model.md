# Data Model

The MySQL schema is intentionally compact so teams can audit the awareness workflow without collecting excessive personal data.

## Tables

| Table | Purpose |
| --- | --- |
| `programs` | Program status, residency label, and cadence policy |
| `participants` | Private participant attribution, department, investigator level, and MFA policy |
| `simulation_missions` | Narrative mission metadata, difficulty tier, token, launch time, and harmless payload label |
| `telemetry_signals` | Safe interaction telemetry such as hover, report, attachment preview, and recovery completion |
| `reports` | Report speed, indicator count, and bounty eligibility |
| `recovery_quests` | Non-punitive learning scenarios for missed simulations |
| `department_scores` | Aggregated department-level duel scores |
| `participant_summary` | View that summarizes individual detection rate and recovery status for authorized administrators |

## Minimization Notes

- `employee_ref_hash` should be derived outside the platform from an approved identity reference.
- Peer-visible views should use aliases or aggregate departments.
- `metadata_json` should store indicator labels and safe technical metadata, not raw message bodies, credentials, or unnecessary personal data.
- Reports should preserve evidence sufficient to improve training without becoming a disciplinary surveillance system.
