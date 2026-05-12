<?php
declare(strict_types=1);
?>
<div class="revision-list">
    <?php foreach (($selected['revisions'] ?? []) as $revision): ?>
        <div class="revision-item">
            <div class="revision-meta">
                <strong><?= e($revision['author'] ?? 'System') ?></strong>
                <span><?= e(format_datetime((string) ($revision['at'] ?? null))) ?></span>
            </div>
            <pre><?= e($revision['content'] ?? '') ?></pre>
        </div>
    <?php endforeach; ?>
</div>

