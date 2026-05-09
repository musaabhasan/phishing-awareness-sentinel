# Security And Privacy

This platform handles sensitive behavioral data. It should be deployed with strict access control, minimal retention, and transparent internal governance.

## Safe Simulation Rules

- Never request real credentials, MFA codes, card numbers, private keys, or payment data.
- Never deliver executable payloads or weaponized attachments.
- Use harmless tracked URLs under an approved institutional domain.
- Clearly separate production incident workflows from simulation records.
- Keep simulation content approved by security, HR, legal, and communications where required.

## Access Control

- Require MFA for administrators.
- Restrict individual participant records to authorized awareness and security staff.
- Show peer-facing results only in aggregate.
- Use role-based access for campaign manager, analyst, reviewer, and viewer roles.

## Database Security

- Use PDO prepared statements for all writes.
- Store employee identifiers as hashes where possible.
- Keep raw HR identity mapping outside the simulation platform unless there is a strong operational need.
- Encrypt database volumes and backups.
- Restrict direct database access to administrators.

## Logging And Retention

Telemetry can reveal behavior patterns. Retain only the data needed for awareness improvement, reporting, and audit. Delete or aggregate older records according to the institution's retention policy.

## Data Residency

Deploy application servers, databases, backups, logs, and exports only in approved hosting boundaries. The `DATA_RESIDENCY_REGION` setting is a control label; infrastructure teams must still verify cloud region, backup region, support access, and export handling.

## Administrative MFA

The repo includes the policy and database fields for MFA enforcement. Production deployments should integrate with an institutional identity provider or a vetted TOTP/WebAuthn implementation before allowing sensitive administration.
