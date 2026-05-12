<?php
declare(strict_types=1);

$canEdit = ($role ?? '') === 'super-admin';
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">System settings</div>
            <h2>Heartbeat, retry, session, and retention controls</h2>
        </div>
    </div>

    <form class="settings-grid" method="post" action="/settings/save">
        <input type="hidden" name="role" value="<?= e($role) ?>">
        <input type="hidden" name="department" value="<?= e($department) ?>">

        <?php foreach ([
            'heartbeat_threshold' => 'Heartbeat threshold',
            'retry_limit' => 'Retry limit',
            'session_minutes' => 'Session minutes',
            'retention_days' => 'Retention days',
            'canary_percent' => 'Canary percent',
            'rollback_threshold' => 'Rollback threshold',
            'maintenance_window' => 'Maintenance window',
            'refresh_seconds' => 'Refresh seconds',
        ] as $key => $label): ?>
            <label>
                <span><?= e($label) ?></span>
                <input type="<?= $key === 'maintenance_window' ? 'text' : 'number' ?>" name="<?= e($key) ?>" value="<?= e((string) ($settings[$key] ?? '')) ?>"<?= $canEdit ? '' : ' disabled' ?>>
            </label>
        <?php endforeach; ?>

        <div class="form-actions">
            <?php if ($canEdit): ?>
                <button class="btn btn-primary" type="submit">Save settings</button>
            <?php else: ?>
                <div class="muted">Only super admins can save settings.</div>
            <?php endif; ?>
        </div>
    </form>
</section>

