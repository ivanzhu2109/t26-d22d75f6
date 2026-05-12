<?php
declare(strict_types=1);
?>
<div class="stack compact-stack">
    <?php foreach (($alerts ?? []) as $alert): ?>
        <article class="feed-item">
            <div class="feed-head">
                <div>
                    <div class="<?= severity_badge((string) $alert['severity']) ?>"><?= e(ucfirst((string) $alert['severity'])) ?></div>
                    <strong><?= e($alert['title']) ?></strong>
                </div>
                <div class="<?= badge_class((string) $alert['status']) ?>"><?= e(ucfirst((string) $alert['status'])) ?></div>
            </div>
            <div class="muted">
                Endpoint #<?= e((string) $alert['endpoint_id']) ?> • <?= e(format_datetime((string) $alert['created_at'])) ?>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (($alerts ?? []) === []): ?>
        <div class="empty-state">No alerts are visible in the current scope.</div>
    <?php endif; ?>
</div>

