<?php
declare(strict_types=1);

$endpoint = $endpoint ?? [];
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">Endpoint detail</div>
            <h2><?= e($endpoint['hostname'] ?? 'Unknown endpoint') ?></h2>
        </div>
        <a class="btn btn-secondary" href="<?= e(url_for('/', $query ?? [])) ?>">Back to dashboard</a>
    </div>

    <div class="detail-meta">
        <div class="meta-card">
            <span>Hostname</span>
            <strong><?= e($endpoint['hostname'] ?? '-') ?></strong>
        </div>
        <div class="meta-card">
            <span>IP / MAC</span>
            <strong><?= e(($endpoint['ip'] ?? '-') . ' / ' . ($endpoint['mac_address'] ?? '-')) ?></strong>
        </div>
        <div class="meta-card">
            <span>Status</span>
            <strong class="<?= badge_class((string) ($endpoint['status'] ?? 'unknown')) ?>"><?= e(ucfirst((string) ($endpoint['status'] ?? 'unknown'))) ?></strong>
        </div>
        <div class="meta-card">
            <span>Patch</span>
            <strong class="<?= badge_class((string) ($endpoint['patch_status'] ?? 'pending')) ?>"><?= e(ucfirst(str_replace('_', ' ', (string) ($endpoint['patch_status'] ?? 'pending')))) ?></strong>
        </div>
    </div>

    <div class="grid grid-two">
        <div class="subpanel">
            <h3>Hardware profile</h3>
            <table class="table compact">
                <tbody>
                <tr><th>OS</th><td><?= e(($endpoint['os_type'] ?? '-') . ' ' . ($endpoint['os_version'] ?? '')) ?></td></tr>
                <tr><th>Department</th><td><?= e($endpoint['department'] ?? '-') ?></td></tr>
                <tr><th>Location</th><td><?= e($endpoint['location_tag'] ?? '-') ?></td></tr>
                <tr><th>Assigned technician</th><td><?= e($endpoint['assigned_technician'] ?? '-') ?></td></tr>
                <tr><th>CPU</th><td><?= e($endpoint['hardware']['cpu'] ?? '-') ?></td></tr>
                <tr><th>Memory</th><td><?= e((string) ($endpoint['hardware']['memory_gb'] ?? '-')) ?> GB</td></tr>
                <tr><th>Storage</th><td><?= e($endpoint['hardware']['storage'] ?? '-') ?></td></tr>
                </tbody>
            </table>
        </div>

        <div class="subpanel">
            <h3>Installed software</h3>
            <div class="tag-cloud">
                <?php foreach (($endpoint['software_inventory'] ?? []) as $software): ?>
                    <span class="tag"><?= e($software) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="grid grid-two">
    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Uptime history</div>
                <h2>Previous 30 days</h2>
            </div>
        </div>
        <div class="chart">
            <?php foreach (($series ?? []) as $point): ?>
                <div class="bar-wrap">
                    <span class="bar" style="height: <?= e((string) $point['height']) ?>%"></span>
                    <small><?= e(substr((string) $point['date'], 5, 5)) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Chronological alert log</div>
                <h2>Endpoint activity</h2>
            </div>
        </div>
        <div class="timeline">
            <?php foreach (($alerts ?? []) as $alert): ?>
                <div class="timeline-item">
                    <div class="<?= severity_badge((string) ($alert['severity'] ?? 'info')) ?>"><?= e(ucfirst((string) ($alert['severity'] ?? 'info'))) ?></div>
                    <div>
                        <strong><?= e($alert['message'] ?? '') ?></strong>
                        <div class="muted"><?= e(format_datetime((string) ($alert['at'] ?? null))) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

