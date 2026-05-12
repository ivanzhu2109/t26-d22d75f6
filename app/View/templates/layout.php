<?php
declare(strict_types=1);

$scopeQuery = $query ?? ['role' => $role ?? 'super-admin', 'department' => $department ?? 'Network'];
$navItems = [
    ['label' => 'Dashboard', 'path' => '/'],
    ['label' => 'Alerts', 'path' => '/alerts'],
    ['label' => 'Scripts', 'path' => '/scripts'],
    ['label' => 'Users', 'path' => '/users'],
    ['label' => 'Patch Policies', 'path' => '/patch-policies'],
    ['label' => 'Settings', 'path' => '/settings'],
];

$canExportAudit = ($role ?? '') === 'super-admin';
$refreshUrl = $currentPath === '/' ? url_for('/api/dashboard', $scopeQuery) : '';
$refreshSeconds = (int) ($refreshSeconds ?? 60);
$selectedDepartment = (string) ($department ?? 'Network');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'SentryDesk Endpoint Guardian') ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body data-role="<?= e($role ?? 'super-admin') ?>"
      data-department="<?= e($selectedDepartment) ?>"
      data-refresh-url="<?= e($refreshUrl) ?>"
      data-refresh-seconds="<?= e((string) $refreshSeconds) ?>">
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">SD</div>
            <div>
                <div class="brand-name">SentryDesk</div>
                <div class="brand-sub">Endpoint Guardian</div>
            </div>
        </div>

<form class="scope-panel" method="get" action="<?= e($formAction ?? ($currentPath ?? '/')) ?>">
            <label>
                <span>Role</span>
                <select name="role">
                    <option value="super-admin"<?= selected('super-admin', (string) ($role ?? 'super-admin')) ?>>Super Admin</option>
                    <option value="admin"<?= selected('admin', (string) ($role ?? 'super-admin')) ?>>Admin</option>
                    <option value="technician"<?= selected('technician', (string) ($role ?? 'super-admin')) ?>>Technician</option>
                    <option value="viewer"<?= selected('viewer', (string) ($role ?? 'super-admin')) ?>>Read-Only Viewer</option>
                </select>
            </label>

            <label>
                <span>Department</span>
                <select name="department">
                    <?php foreach (['Network', 'Infrastructure', 'Finance', 'Operations', 'Support'] as $departmentName): ?>
                        <option value="<?= e($departmentName) ?>"<?= selected($departmentName, $selectedDepartment) ?>>
                            <?= e($departmentName) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <?php foreach ($scopeQuery as $key => $value): ?>
                <?php if (!in_array($key, ['role', 'department'], true)): ?>
                    <input type="hidden" name="<?= e($key) ?>" value="<?= e((string) $value) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <button class="btn btn-primary" type="submit">Apply Scope</button>
        </form>

        <nav class="nav">
            <?php foreach ($navItems as $item): ?>
                <a class="<?= ($currentPath ?? '/') === $item['path'] ? 'nav-item active' : 'nav-item' ?>" href="<?= e(url_for($item['path'], $scopeQuery)) ?>">
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
            <?php if ($canExportAudit): ?>
                <a class="nav-item" href="<?= e(url_for('/audit/export.csv', $scopeQuery)) ?>">Export Audit CSV</a>
            <?php endif; ?>
        </nav>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <div class="eyebrow">Air-gapped operations cockpit</div>
                <h1><?= e($title ?? 'SentryDesk Endpoint Guardian') ?></h1>
            </div>
            <div class="topbar-meta">
                <div class="pill">Role: <?= e(menu_label((string) ($role ?? 'super-admin'))) ?></div>
                <div class="pill">Scope: <?= e($selectedDepartment) ?></div>
            </div>
        </header>

        <?php if (!empty($message)): ?>
            <div class="flash flash-success"><?= e((string) $message) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="flash flash-error"><?= e((string) $error) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>
</div>
<script src="/assets/app.js"></script>
</body>
</html>
