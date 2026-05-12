<?php
declare(strict_types=1);
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">Alert center</div>
            <h2>Severity, ack, snooze, and resolution workflow</h2>
        </div>
    </div>

    <form class="filters" method="get" action="/alerts">
        <input type="hidden" name="role" value="<?= e($role) ?>">
        <input type="hidden" name="department" value="<?= e($department) ?>">
        <label>
            <span>Severity</span>
            <select name="severity">
                <option value="">All</option>
                <?php foreach (['info', 'warning', 'critical'] as $severity): ?>
                    <option value="<?= e($severity) ?>"<?= selected($severity, (string) ($query['severity'] ?? '')) ?>><?= e(ucfirst($severity)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span>Status</span>
            <select name="alert_status">
                <option value="">All</option>
                <?php foreach (['open', 'acknowledged', 'snoozed', 'resolved'] as $status): ?>
                    <option value="<?= e($status) ?>"<?= selected($status, (string) ($query['alert_status'] ?? '')) ?>><?= e(ucfirst($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-secondary" type="submit">Filter</button>
    </form>

    <div class="stack">
        <?php foreach (($alerts ?? []) as $alert): ?>
            <div class="alert-card">
                <div class="alert-meta">
                    <div>
                        <div class="<?= severity_badge((string) $alert['severity']) ?>"><?= e(ucfirst((string) $alert['severity'])) ?></div>
                        <h3><?= e($alert['title']) ?></h3>
                        <div class="muted">
                            <?= e($alert['endpoint']['hostname'] ?? 'Unknown endpoint') ?> • <?= e(format_datetime((string) $alert['created_at'])) ?>
                        </div>
                    </div>
                    <div class="<?= badge_class((string) $alert['status']) ?>"><?= e(ucfirst((string) $alert['status'])) ?></div>
                </div>

                <?php if (!empty($alert['notes'])): ?>
                    <div class="note-list">
                        <?php foreach ($alert['notes'] as $note): ?>
                            <div class="note-item"><?= e($note) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($role !== 'viewer'): ?>
                    <form class="alert-actions" method="post" action="/alerts/action">
                        <input type="hidden" name="role" value="<?= e($role) ?>">
                        <input type="hidden" name="department" value="<?= e($department) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $alert['id']) ?>">
                        <input type="text" name="note" placeholder="Technician note">
                        <select name="status">
                            <option value="acknowledged">Acknowledge</option>
                            <option value="snoozed">Snooze</option>
                            <option value="resolved">Resolve</option>
                        </select>
                        <select name="snooze_hours">
                            <option value="1">1 hour</option>
                            <option value="4">4 hours</option>
                            <option value="8">8 hours</option>
                        </select>
                        <button class="btn btn-primary" type="submit">Apply</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

