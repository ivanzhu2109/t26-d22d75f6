<?php
declare(strict_types=1);
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">Patch policies</div>
            <h2>Target OS, severity, and deployment windows</h2>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Target OS</th>
                <th>Severity</th>
                <th>Window</th>
                <th>Canary</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach (($policies ?? []) as $policy): ?>
                <tr>
                    <td><?= e($policy['name']) ?></td>
                    <td><?= e($policy['target_os']) ?></td>
                    <td><span class="<?= severity_badge((string) $policy['severity']) ?>"><?= e($policy['severity']) ?></span></td>
                    <td><?= e($policy['window']) ?></td>
                    <td><?= e((string) $policy['canary_percent']) ?>%</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

