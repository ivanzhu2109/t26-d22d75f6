<?php
declare(strict_types=1);

$currentSort = (string) (($filters['sort'] ?? 'last_seen') ?? 'last_seen');
$currentDirection = (string) (($filters['direction'] ?? 'desc') ?? 'desc');
$baseQuery = $query ?? [];

$sortLink = static function (string $key) use ($baseQuery, $currentSort, $currentDirection): string {
    $direction = ($currentSort === $key && $currentDirection === 'asc') ? 'desc' : 'asc';
    return url_for('/', array_merge($baseQuery, ['sort' => $key, 'direction' => $direction]));
};
?>
<div class="table-wrap">
    <table class="table">
        <thead>
        <tr>
            <th><a href="<?= e($sortLink('hostname')) ?>">Hostname</a></th>
            <th><a href="<?= e($sortLink('status')) ?>">Status</a></th>
            <th><a href="<?= e($sortLink('os_type')) ?>">OS</a></th>
            <th><a href="<?= e($sortLink('department')) ?>">Department</a></th>
            <th><a href="<?= e($sortLink('last_seen')) ?>">Last seen</a></th>
            <th>Patch</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach (($endpoints ?? []) as $endpoint): ?>
            <tr>
                <td>
                    <a href="<?= e(url_for('/endpoint', array_merge($query ?? [], ['id' => $endpoint['id']]))) ?>">
                        <?= e($endpoint['hostname']) ?>
                    </a>
                    <div class="muted"><?= e($endpoint['ip']) ?></div>
                </td>
                <td><span class="<?= badge_class((string) $endpoint['status']) ?>"><?= e(ucfirst((string) $endpoint['status'])) ?></span></td>
                <td><?= e($endpoint['os_type'] . ' ' . $endpoint['os_version']) ?></td>
                <td><?= e($endpoint['department']) ?></td>
                <td><?= e(format_datetime((string) $endpoint['last_seen'])) ?></td>
                <td><span class="<?= badge_class((string) $endpoint['patch_status']) ?>"><?= e(ucfirst(str_replace('_', ' ', (string) $endpoint['patch_status']))) ?></span></td>
            </tr>
        <?php endforeach; ?>
        <?php if (($endpoints ?? []) === []): ?>
            <tr>
                <td colspan="6" class="empty-state">No endpoints matched the current scope.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

