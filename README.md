# Phishing Awareness Sentinel

Phishing Awareness Sentinel is a PHP 8.3 and MySQL 8 platform for safe, gamified phishing-awareness simulations. It turns institutional security training into a narrative-driven program with cyber-investigator roles, time-sensitive reporting bounties, adaptive difficulty, departmental duels, recovery quests, telemetry, and governance controls.

The framework is intentionally defensive. It does not harvest credentials, execute payloads, deliver malware, or encourage deception outside an approved awareness program. Simulations use harmless tracked links and benign attachment placeholders, with reporting, recovery, and evidence workflows designed for institutional security teams.

## Core Capabilities

| Area | Capability |
| --- | --- |
| Narrative training | Cyber-investigator story arcs, case files, mission briefs, clue sets, and level-aware scenario wording |
| Time-sensitive bounties | Digital credit logic for rapid reports within the first 60 minutes |
| Adaptive difficulty | Level recommendations based on 90-day detection rate, reporting speed, and indicator accuracy |
| Departmental duels | Aggregated department leaderboards without exposing individual performance to peers |
| Recovery quests | Non-punitive micro-scenarios for users who miss or mishandle a simulation |
| MySQL telemetry | Interaction records for report speed, link hover actions, attachment hygiene, indicator identification, and recovery completion |
| Reporting API | Safe JSON endpoint that validates simulation tokens and records report quality |
| Payload simulation | Harmless tracked URLs and benign file labels for attachment hygiene training |
| Privacy and attribution | Named individual tracking for authorized admins, with peer-facing anonymization and aggregated scores |
| MFA-ready admin model | Administrative access policy requiring MFA before program configuration or sensitive reports |
| User fatigue controls | Cadence policy limiting simulation frequency per user and requiring campaign review |
| Data residency controls | Deployment checklist for keeping application code, database, logs, backups, and exports in approved hosting boundaries |
| Secure implementation | PDO prepared statements, output escaping, no raw API token exposure, and safe demo defaults |

## Architecture

```text
Participant
  -> simulation message
  -> harmless tracked URL or report action
  -> reporting / telemetry API
  -> MySQL evidence store
  -> scoring, bounties, recovery quests, and level recommendations
  -> admin dashboard and aggregate department duel views
```

## Repository Structure

| Path | Purpose |
| --- | --- |
| `public/` | Dashboard, safe simulation landing page, and JSON APIs |
| `src/` | Configuration, database, repository, narrative, and leveling services |
| `database/` | MySQL schema and seed data |
| `docs/` | Architecture, governance, deployment, API, and data model documentation |
| `examples/` | Example reporting and telemetry payloads |
| `bin/` | Local validation scripts |

## Quick Start

Run without MySQL for a UI preview:

```bash
php -S 127.0.0.1:8099 -t public
```

Open <http://127.0.0.1:8099>.

Run with MySQL:

```bash
cp .env.example .env
docker compose up --build
```

Open <http://127.0.0.1:8099>.

## API Examples

Record a simulation report:

```bash
curl -X POST http://127.0.0.1:8099/api/report.php \
  -H "Content-Type: application/json" \
  -d @examples/reporting-payload.json
```

Record telemetry:

```bash
curl -X POST http://127.0.0.1:8099/api/telemetry.php \
  -H "Content-Type: application/json" \
  -d @examples/telemetry-payload.json
```

## Safety Baseline

- Do not collect credentials, payment data, private tokens, or session cookies.
- Do not send simulations outside an authorized institutional awareness program.
- Keep simulation links and attachments harmless.
- Disclose program rules internally before launch.
- Limit campaign cadence to reduce user fatigue.
- Use recovery quests instead of public shaming or punitive scoring.
- Restrict individual performance records to authorized administrators.
- Keep peer-visible leaderboards aggregated at department or team level.
- Require MFA for all administrative access.
- Store telemetry and audit exports only in approved hosting boundaries.

## Validation

```bash
php bin/lint.php
```

The lint script checks PHP syntax across the platform.

## Documentation

- [Architecture](docs/architecture.md)
- [Gamification Model](docs/gamification-model.md)
- [Security and Privacy](docs/security-and-privacy.md)
- [Data Model](docs/data-model.md)
- [API Reference](docs/api.md)
- [Deployment Guide](docs/deployment.md)

## License

MIT License. See [LICENSE](LICENSE).
