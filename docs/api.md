# API Reference

The current API surface is intentionally narrow.

## `POST /api/report.php`

Records a participant report for a simulation token.

```json
{
  "simulation_token": "demo-vendor-invoice",
  "indicator_count": 3,
  "reported_at": "2026-05-09T09:24:00Z"
}
```

Response:

```json
{
  "accepted": true,
  "report_minutes": 24,
  "bounty_awarded": true,
  "message": "Rapid report bounty awarded."
}
```

## `POST /api/telemetry.php`

Records safe interaction telemetry.

```json
{
  "simulation_token": "demo-vendor-invoice",
  "event_type": "hover",
  "metadata": {
    "indicator": "lookalike-domain",
    "client_surface": "web-preview"
  }
}
```

Response:

```json
{
  "accepted": true,
  "message": "Telemetry recorded."
}
```

## API Security

- Accept only JSON.
- Validate simulation tokens.
- Use prepared statements for all persistence.
- Avoid sending raw personal data in telemetry metadata.
- Add authenticated admin-only endpoints before exposing detailed participant data.
