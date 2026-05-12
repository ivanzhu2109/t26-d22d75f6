<?php
declare(strict_types=1);
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">RBAC users</div>
            <h2>Force-reset and access scope overview</h2>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Role</th>
                <th>Department</th>
                <th>Status</th>
                <th>Reset required</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach (($users ?? []) as $user): ?>
                <tr>
                    <td><?= e($user['name']) ?></td>
                    <td><?= e(menu_label((string) $user['role'])) ?></td>
                    <td><?= e($user['department'] ?? '—') ?></td>
                    <td><span class="<?= badge_class((string) $user['status']) ?>"><?= e(ucfirst((string) $user['status'])) ?></span></td>
                    <td><?= !empty($user['password_reset_required']) ? 'Yes' : 'No' ?></td>
                    <td>
                        <?php if ($role === 'super-admin'): ?>
                            <form method="post" action="/users/reset">
                                <input type="hidden" name="role" value="<?= e($role) ?>">
                                <input type="hidden" name="department" value="<?= e($department) ?>">
                                <input type="hidden" name="id" value="<?= e((string) $user['id']) ?>">
                                <button class="btn btn-secondary" type="submit">Force reset</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

