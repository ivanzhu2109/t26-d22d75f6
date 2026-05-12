<?php
declare(strict_types=1);
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">Audit trail</div>
            <h2>Immutable action log</h2>
        </div>
        <a class="btn btn-secondary" href="<?= e(url_for('/audit/export.csv', $query ?? [])) ?>">Download CSV</a>
    </div>

    <div class="table-wrap">
        <table class="table compact">
            <thead>
            <tr>
                <th>Time</th>
                <th>Actor</th>
                <th>Action</th>
                <th>Message</th>
                <th>Context</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach (($entries ?? []) as $entry): ?>
                <tr>
                    <td><?= e(format_datetime((string) $entry['created_at'])) ?></td>
                    <td><?= e($entry['actor']) ?></td>
                    <td><span class="<?= badge_class((string) $entry['action']) ?>"><?= e($entry['action']) ?></span></td>
                    <td><?= e($entry['message']) ?></td>
                    <td><code><?= e(json_encode($entry['context'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}') ?></code></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

