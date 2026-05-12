<?php
declare(strict_types=1);
?>
<section class="panel panel-hero">
    <div class="panel-head">
        <div>
            <div class="panel-kicker">Daily operations cockpit</div>
            <h2>Fleet overview refreshed from the local database</h2>
        </div>
        <div class="muted" id="last-refreshed">Manual refresh and 60-second polling are enabled.</div>
    </div>
    <div id="dashboard-summary" data-dashboard-summary>
        <?= $this->render('partials/dashboard_cards', get_defined_vars()) ?>
    </div>
</section>

<section class="grid grid-two">
    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Endpoint table</div>
                <h2>Sortable, filterable fleet view</h2>
            </div>
        </div>

        <form class="filters" method="get" action="/">
            <input type="hidden" name="role" value="<?= e($role) ?>">
            <input type="hidden" name="department" value="<?= e($department) ?>">
            <label>
                <span>Status</span>
                <select name="status">
                    <option value="">All</option>
                    <?php foreach (['online', 'offline', 'warning', 'critical'] as $status): ?>
                        <option value="<?= e($status) ?>"<?= selected($status, (string) ($filters['status'] ?? '')) ?>><?= e(ucfirst($status)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>OS Type</span>
                <select name="os">
                    <option value="">All</option>
                    <?php foreach (($osTypes ?? []) as $osType): ?>
                        <option value="<?= e($osType) ?>"<?= selected($osType, (string) ($filters['os'] ?? '')) ?>><?= e($osType) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>Department</span>
                <select name="department_filter">
                    <option value="">All</option>
                    <?php foreach (($departments ?? []) as $dept): ?>
                        <option value="<?= e($dept) ?>"<?= selected($dept, (string) ($filters['department_filter'] ?? '')) ?>><?= e($dept) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>Sort</span>
                <select name="sort">
                    <?php foreach (['last_seen' => 'Last Seen', 'hostname' => 'Hostname', 'status' => 'Status', 'department' => 'Department'] as $key => $label): ?>
                        <option value="<?= e($key) ?>"<?= selected($key, (string) ($filters['sort'] ?? 'last_seen')) ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>Direction</span>
                <select name="direction">
                    <option value="desc"<?= selected('desc', (string) ($filters['direction'] ?? 'desc')) ?>>Descending</option>
                    <option value="asc"<?= selected('asc', (string) ($filters['direction'] ?? 'desc')) ?>>Ascending</option>
                </select>
            </label>
            <button class="btn btn-secondary" type="submit">Apply</button>
        </form>

        <div id="dashboard-table" data-dashboard-table>
            <?= $this->render('partials/endpoint_table', get_defined_vars()) ?>
        </div>
    </div>

    <div class="stack">
        <section class="panel">
            <div class="panel-head">
                <div>
                    <div class="panel-kicker">Alert feed</div>
                    <h2>Live alert stream</h2>
                </div>
            </div>
            <div id="dashboard-alerts" data-dashboard-alerts>
                <?= $this->render('partials/alert_feed', get_defined_vars()) ?>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <div class="panel-kicker">Operations toolbox</div>
                    <h2>Authorized remote actions</h2>
                </div>
            </div>

            <form class="operation-form" method="post" action="/operations/execute">
                <input type="hidden" name="role" value="<?= e($role) ?>">
                <input type="hidden" name="department" value="<?= e($department) ?>">
                <label>
                    <span>Action</span>
                    <select name="action">
                        <option value="reboot">Remote reboot</option>
                        <option value="service_start">Start service</option>
                        <option value="service_stop">Stop service</option>
                        <option value="push_config">Push config</option>
                        <option value="firmware_upgrade">Firmware upgrade</option>
                    </select>
                </label>
                <label>
                    <span>Endpoint</span>
                    <select name="endpoint_id">
                        <?php foreach (($endpoints ?? []) as $endpoint): ?>
                            <option value="<?= e((string) $endpoint['id']) ?>">
                                <?= e($endpoint['hostname'] . ' • ' . $endpoint['department']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <span>Service name</span>
                    <input type="text" name="service_name" value="sentry-agent">
                </label>
                <label>
                    <span>Config key</span>
                    <input type="text" name="config_key" value="heartbeat_interval">
                </label>
                <label>
                    <span>Config value</span>
                    <input type="text" name="config_value" value="60">
                </label>
                <button class="btn btn-primary" type="submit">Queue operation</button>
            </form>

            <div class="mini-list">
                <?php foreach (($patchPolicies ?? []) as $policy): ?>
                    <div class="mini-row">
                        <strong><?= e($policy['name']) ?></strong>
                        <span><?= e($policy['target_os']) ?> • <?= e($policy['window']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>
