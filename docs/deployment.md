# Deployment Guide

## Minimum Deployment Controls

- PHP 8.3 with PDO MySQL enabled.
- MySQL 8.0 using `utf8mb4`.
- HTTPS termination at the load balancer or reverse proxy.
- Administrative MFA through an identity provider or vetted MFA implementation.
- Encrypted database volume and encrypted backups.
- Centralized audit logging with privacy minimization.
- Approved hosting region for application, database, logs, backups, and exports.

## Environment

Copy `.env.example` to `.env` and update:

- `APP_KEY`
- `MYSQL_HOST`
- `MYSQL_DATABASE`
- `MYSQL_USER`
- `MYSQL_PASSWORD`
- `DATA_RESIDENCY_REGION`
- `SIMULATION_MAX_PER_USER_PER_MONTH`

## Production Notes

- Keep `SIMULATION_SEND_ENABLED=false` until governance approval and test campaign sign-off.
- Start with read-only dashboards and reporting APIs before enabling any outbound mailer.
- Use a vetted mail provider with SPF, DKIM, and DMARC alignment.
- Run a tabletop exercise before the first institution-wide campaign.
- Review cadence, complaints, opt-out handling, and recovery quest completion monthly.

## Local Docker

```bash
docker compose up --build
```

The MySQL container loads `database/schema.sql` and `database/seed.sql` on first startup.
