<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

$token = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($_GET['t'] ?? 'demo-token'));
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulation Landing</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body class="plain-page">
    <main class="notice-panel">
        <p class="eyebrow">Safe Simulation</p>
        <h1>Training interaction recorded</h1>
        <p>This was a harmless awareness simulation. No credential collection, malware delivery, or external payload execution occurs in this framework.</p>
        <button class="primary" id="reportBtn">Report this simulation</button>
        <pre id="result" class="api-result"></pre>
    </main>
    <script>
        document.getElementById('reportBtn').addEventListener('click', async () => {
            const response = await fetch('/api/report.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    simulation_token: '<?= htmlspecialchars($token, ENT_QUOTES) ?>',
                    indicator_count: 3,
                    reported_at: new Date().toISOString()
                })
            });
            document.getElementById('result').textContent = JSON.stringify(await response.json(), null, 2);
        });
    </script>
</body>
</html>
