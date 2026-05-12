<?php
declare(strict_types=1);

$summary = $summary ?? [];
$patchCounts = $patchCounts ?? [];
?>
<div class="summary-grid">
    <div class="summary-card">
        <span>Total endpoints</span>
        <strong><?= e((string) ($summary['total'] ?? 0)) ?></strong>
    </div>
    <div class="summary-card">
        <span>Online</span>
        <strong><?= e((string) ($summary['online'] ?? 0)) ?></strong>
    </div>
    <div class="summary-card">
        <span>Offline</span>
        <strong><?= e((string) ($summary['offline'] ?? 0)) ?></strong>
    </div>
    <div class="summary-card">
        <span>Critical alerts</span>
        <strong><?= e((string) ($summary['critical_alerts'] ?? 0)) ?></strong>
    </div>
    <div class="summary-card">
        <span>Patch compliance</span>
        <strong><?= e((string) ($summary['patch_compliance'] ?? 0)) ?>%</strong>
    </div>
</div>

<div class="small-metrics">
    <div class="metric-line"><span>Deployed</span><strong><?= e((string) ($patchCounts['deployed'] ?? 0)) ?></strong></div>
    <div class="metric-line"><span>Pending</span><strong><?= e((string) ($patchCounts['pending'] ?? 0)) ?></strong></div>
    <div class="metric-line"><span>Failed</span><strong><?= e((string) ($patchCounts['failed'] ?? 0)) ?></strong></div>
    <div class="metric-line"><span>Rolled back</span><strong><?= e((string) ($patchCounts['rolled_back'] ?? 0)) ?></strong></div>
</div>

