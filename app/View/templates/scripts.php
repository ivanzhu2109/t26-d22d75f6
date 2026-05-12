<?php
declare(strict_types=1);
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">Remediation scripts</div>
            <h2>Editor with revision trail</h2>
        </div>
    </div>

    <div class="grid grid-two scripts-layout">
        <aside class="subpanel">
            <h3>Saved scripts</h3>
            <div class="list">
                <?php foreach (($scripts ?? []) as $script): ?>
                    <a class="<?= (int) ($selected['id'] ?? 0) === (int) $script['id'] ? 'list-item active' : 'list-item' ?>" href="<?= e(url_for('/scripts', array_merge($query ?? [], ['id' => $script['id']]))) ?>">
                        <strong><?= e($script['name']) ?></strong>
                        <span><?= e($script['description']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>

        <div class="subpanel">
            <h3>Editor</h3>
            <?php if (!empty($selected)): ?>
                <form method="post" action="/scripts/save" class="editor-form">
                    <input type="hidden" name="role" value="<?= e($role) ?>">
                    <input type="hidden" name="department" value="<?= e($department) ?>">
                    <input type="hidden" name="id" value="<?= e((string) $selected['id']) ?>">
                    <label>
                        <span>Name</span>
                        <input type="text" value="<?= e($selected['name']) ?>" disabled>
                    </label>
                    <label>
                        <span>Description</span>
                        <input type="text" value="<?= e($selected['description']) ?>" disabled>
                    </label>
                    <label>
                        <span>Content</span>
                        <textarea name="content" rows="12"><?= e($selected['content']) ?></textarea>
                    </label>
                    <button class="btn btn-primary" type="submit">Save revision</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($selected)): ?>
        <div class="subpanel">
            <h3>Last ten revisions</h3>
            <?= $this->render('partials/revision_list', ['selected' => $selected]) ?>
        </div>
    <?php endif; ?>
</section>

