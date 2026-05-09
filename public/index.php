<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

use Sentinel\Database;
use Sentinel\NarrativeEngine;
use Sentinel\Repository;

$repository = new Repository(Database::connect());
$data = $repository->dashboard();
$brief = (new NarrativeEngine())->generateBrief($data['investigators'][0] ?? []);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phishing Awareness Sentinel</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark">S</span>
            <div>
                <strong>Sentinel</strong>
                <small>Awareness Command</small>
            </div>
        </div>
        <nav>
            <a href="#dashboard">Dashboard</a>
            <a href="#missions">Missions</a>
            <a href="#duels">Duels</a>
            <a href="#quests">Recovery</a>
            <a href="#governance">Governance</a>
        </nav>
        <div class="residency">
            <span>Residency control</span>
            <strong><?= e($data['program']['residency_region'] ?? 'Configured region') ?></strong>
            <small>Code, database, backups, and audit exports must remain in approved hosting boundaries.</small>
        </div>
    </aside>

    <main>
        <section id="dashboard" class="hero">
            <div>
                <p class="eyebrow">Gamified phishing awareness framework</p>
                <h1><?= e($data['program']['name'] ?? 'Operation Signal Lantern') ?></h1>
                <p class="hero-copy">Narrative-driven security training with safe simulations, rapid-report bounties, adaptive difficulty, recovery quests, departmental duels, and privacy-aware telemetry.</p>
            </div>
            <div class="case-card">
                <span class="case-label"><?= e($brief['case_name']) ?></span>
                <h2><?= e($brief['subject']) ?></h2>
                <p><?= e($brief['body']) ?></p>
            </div>
        </section>

        <section class="metric-grid" aria-label="Program metrics">
            <article>
                <span>Participants</span>
                <strong><?= e($data['metrics']['participants']) ?></strong>
                <small>Attributed privately, aggregated publicly</small>
            </article>
            <article>
                <span>Active missions</span>
                <strong><?= e($data['metrics']['active_missions']) ?></strong>
                <small>Cadence limited to reduce fatigue</small>
            </article>
            <article>
                <span>Detection rate</span>
                <strong><?= e($data['metrics']['detection_rate']) ?>%</strong>
                <small>Report + indicator accuracy</small>
            </article>
            <article>
                <span>Fast reports</span>
                <strong><?= e($data['metrics']['fast_reports']) ?></strong>
                <small>Within 60-minute bounty window</small>
            </article>
        </section>

        <section id="missions" class="two-column">
            <div class="panel">
                <div class="panel-head">
                    <p class="eyebrow">Narrative engine</p>
                    <h2>Mission queue</h2>
                </div>
                <div class="mission-list">
                    <?php foreach ($data['missions'] as $mission): ?>
                        <article class="mission">
                            <div>
                                <strong><?= e($mission['title']) ?></strong>
                                <span><?= e($mission['success_metric']) ?></span>
                            </div>
                            <em>Tier <?= e($mission['difficulty_tier']) ?> · <?= e($mission['status']) ?></em>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <p class="eyebrow">MySQL telemetry model</p>
                    <h2>Live signal trail</h2>
                </div>
                <div class="signal-list">
                    <?php foreach ($data['signals'] as $signal): ?>
                        <article>
                            <span><?= e($signal['event_type']) ?></span>
                            <code><?= e($signal['metadata_json']) ?></code>
                            <small><?= e($signal['created_at']) ?></small>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="duels" class="two-column">
            <div class="panel">
                <div class="panel-head">
                    <p class="eyebrow">Departmental duels</p>
                    <h2>Aggregated leaderboard</h2>
                </div>
                <?php foreach ($data['departments'] as $department): ?>
                    <div class="bar-row">
                        <span><?= e($department['department']) ?></span>
                        <div class="bar"><i style="width: <?= min(100, (int) $department['report_rate']) ?>%"></i></div>
                        <strong><?= e($department['score']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <p class="eyebrow">Adaptive difficulty</p>
                    <h2>Investigator progression</h2>
                </div>
                <table>
                    <thead>
                    <tr><th>Alias</th><th>Unit</th><th>Level</th><th>Rate</th><th>Avg report</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($data['investigators'] as $person): ?>
                        <tr>
                            <td><?= e($person['display_name']) ?></td>
                            <td><?= e($person['department']) ?></td>
                            <td><?= e($person['investigator_level']) ?></td>
                            <td><?= e($person['detection_rate']) ?>%</td>
                            <td><?= e($person['avg_report_minutes']) ?>m</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="quests" class="panel">
            <div class="panel-head">
                <p class="eyebrow">Recovery quests</p>
                <h2>Non-punitive remediation paths</h2>
            </div>
            <div class="quest-grid">
                <?php foreach ($data['quests'] as $quest): ?>
                    <article class="quest">
                        <span><?= e($quest['risk_theme']) ?></span>
                        <strong><?= e($quest['title']) ?></strong>
                        <p><?= e($quest['outcome']) ?></p>
                        <small><?= e($quest['duration_minutes']) ?> minutes</small>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="governance" class="panel governance">
            <div>
                <p class="eyebrow">Security and ethics baseline</p>
                <h2>Safe by design</h2>
                <p>The framework uses harmless tracked URLs and benign file placeholders only. It does not collect passwords, session cookies, payment details, or personal secrets. Peer-facing views are department-aggregated, while individual attribution is restricted to authorized administrators with MFA.</p>
            </div>
            <ul>
                <li>Prepared statements for all persistent API writes.</li>
                <li>Simulation send disabled by default.</li>
                <li>Per-user cadence controls to reduce fatigue.</li>
                <li>Recovery quests instead of punitive failure handling.</li>
                <li>Audit-ready telemetry with minimization controls.</li>
            </ul>
        </section>
    </main>
</body>
</html>
