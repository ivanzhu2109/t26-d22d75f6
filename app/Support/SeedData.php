<?php
declare(strict_types=1);

namespace App\Support;

final class SeedData
{
    public static function make(): array
    {
        return [
            'users' => [
                [
                    'id' => 1,
                    'name' => 'Maya Chen',
                    'role' => 'super-admin',
                    'department' => null,
                    'status' => 'active',
                    'password_reset_required' => false,
                ],
                [
                    'id' => 2,
                    'name' => 'Alicia Grant',
                    'role' => 'admin',
                    'department' => 'Infrastructure',
                    'status' => 'active',
                    'password_reset_required' => false,
                ],
                [
                    'id' => 3,
                    'name' => 'Ravi Patel',
                    'role' => 'technician',
                    'department' => 'Network',
                    'status' => 'active',
                    'password_reset_required' => false,
                ],
                [
                    'id' => 4,
                    'name' => 'Sara Holt',
                    'role' => 'viewer',
                    'department' => 'Support',
                    'status' => 'active',
                    'password_reset_required' => false,
                ],
            ],
            'endpoints' => self::endpoints(),
            'alerts' => self::alerts(),
            'scripts' => self::scripts(),
            'settings' => [
                'heartbeat_threshold' => 95,
                'retry_limit' => 3,
                'session_minutes' => 30,
                'retention_days' => 365,
                'canary_percent' => 10,
                'rollback_threshold' => 20,
                'maintenance_window' => '00:00 - 04:00',
                'refresh_seconds' => 60,
            ],
            'patch_policies' => [
                [
                    'id' => 1,
                    'name' => 'Windows Server Critical Track',
                    'target_os' => 'Windows Server 2022',
                    'severity' => 'Critical',
                    'window' => '05/13/2026 01:00 AM - 03:00 AM',
                    'canary_percent' => 10,
                ],
                [
                    'id' => 2,
                    'name' => 'Linux Fleet Monthly Window',
                    'target_os' => 'Ubuntu 22.04',
                    'severity' => 'High',
                    'window' => '05/13/2026 02:30 AM - 04:00 AM',
                    'canary_percent' => 10,
                ],
            ],
            'audit_log' => [
                self::auditEntry(1, 'Maya Chen', 'login', 'Signed in from the operations console', ['role' => 'super-admin']),
                self::auditEntry(2, 'Ravi Patel', 'config_change', 'Adjusted heartbeat threshold for the Network department', ['threshold' => 95]),
                self::auditEntry(3, 'Alicia Grant', 'script_execution', 'Ran a remediation script against three endpoints', ['script' => 'Restart Telemetry Stack']),
                self::auditEntry(4, 'Maya Chen', 'patch_deployment', 'Queued a canary rollout for the Linux fleet', ['policy' => 'Linux Fleet Monthly Window']),
            ],
            'operations' => [],
        ];
    }

    private static function endpoints(): array
    {
        return [
            self::endpoint(
                1,
                'nw-gw-01',
                '10.20.1.11',
                '00-1A-4B-11-7A-10',
                'Windows',
                '11 23H2',
                'Network',
                'DC-A / Rack 4',
                'Ravi Patel',
                'online',
                '2026-05-13T07:30:00+08:00',
                34,
                61,
                'deployed',
                'Intel Core i7-12700',
                32,
                '1.0 TB',
                ['SentryAgent 4.2', 'OpenSSH', 'Wireshark'],
                92.6,
            ),
            self::endpoint(
                2,
                'sql-core-02',
                '10.20.2.21',
                '00-1A-4B-11-7A-20',
                'Windows Server',
                '2022 Datacenter',
                'Infrastructure',
                'DC-B / Rack 8',
                'Alicia Grant',
                'offline',
                '2026-05-12T23:14:00+08:00',
                0,
                88,
                'failed',
                '2 x Xeon Silver 4310',
                64,
                '2.0 TB',
                ['SQL Tools', 'SentryAgent 4.2', 'Backup Bridge'],
                77.3,
            ),
            self::endpoint(
                3,
                'fin-lp-07',
                '10.20.3.17',
                '00-1A-4B-11-7A-30',
                'macOS',
                '14.4',
                'Finance',
                'HQ / Floor 6',
                'Mina Lopez',
                'online',
                '2026-05-13T08:02:00+08:00',
                19,
                44,
                'deployed',
                'Apple M2',
                24,
                '512 GB',
                ['SentryAgent 4.2', 'Keychain Companion', 'Office Suite'],
                98.1,
            ),
            self::endpoint(
                4,
                'ops-scada-03',
                '10.20.4.23',
                '00-1A-4B-11-7A-40',
                'Ubuntu',
                '22.04.4 LTS',
                'Operations',
                'Plant-A / Control Room',
                'Chen Wei',
                'warning',
                '2026-05-13T06:48:00+08:00',
                71,
                93,
                'pending',
                'Intel Xeon D-2141I',
                16,
                '1.0 TB',
                ['SentryAgent 4.2', 'PLC Watcher', 'Node Exporter'],
                84.9,
            ),
            self::endpoint(
                5,
                'sup-telemetry-09',
                '10.20.5.29',
                '00-1A-4B-11-7A-50',
                'Windows',
                '10 22H2',
                'Support',
                'HQ / Helpdesk',
                'Sara Holt',
                'online',
                '2026-05-13T08:15:00+08:00',
                27,
                52,
                'rolled_back',
                'Intel Core i5-10500',
                16,
                '512 GB',
                ['SentryAgent 4.2', 'Remote Assist', 'Screen Share'],
                96.7,
            ),
        ];
    }

    private static function endpoint(
        int $id,
        string $hostname,
        string $ip,
        string $mac,
        string $osType,
        string $osVersion,
        string $department,
        string $location,
        string $technician,
        string $status,
        string $lastSeen,
        int $cpuUsage,
        int $diskUsage,
        string $patchStatus,
        string $cpu,
        int $memoryGb,
        string $storage,
        array $software,
        float $uptimeBase,
    ): array {
        return [
            'id' => $id,
            'hostname' => $hostname,
            'ip' => $ip,
            'mac_address' => $mac,
            'os_type' => $osType,
            'os_version' => $osVersion,
            'department' => $department,
            'location_tag' => $location,
            'assigned_technician' => $technician,
            'status' => $status,
            'last_seen' => $lastSeen,
            'cpu_usage' => $cpuUsage,
            'disk_usage' => $diskUsage,
            'patch_status' => $patchStatus,
            'version' => 1,
            'hardware' => [
                'cpu' => $cpu,
                'memory_gb' => $memoryGb,
                'storage' => $storage,
            ],
            'software_inventory' => $software,
            'uptime_history' => self::uptimeSeries($uptimeBase),
            'alert_log' => self::endpointAlerts($id, $hostname),
        ];
    }

    private static function uptimeSeries(float $base): array
    {
        $series = [];
        $anchor = new \DateTimeImmutable('2026-05-13', new \DateTimeZone('Asia/Shanghai'));

        for ($offset = 29; $offset >= 0; $offset--) {
            $date = $anchor->sub(new \DateInterval('P' . $offset . 'D'));
            $delta = (($offset % 6) - 3) * 1.2;
            $series[] = [
                'date' => $date->format('Y-m-d'),
                'percent' => round(max(72.0, min(100.0, $base + $delta)), 1),
            ];
        }

        return $series;
    }

    private static function endpointAlerts(int $id, string $hostname): array
    {
        return [
            [
                'at' => '2026-05-12T22:40:00+08:00',
                'message' => $hostname . ' reported a transient service interruption',
                'severity' => $id === 2 ? 'critical' : 'warning',
            ],
            [
                'at' => '2026-05-13T06:55:00+08:00',
                'message' => $hostname . ' telemetry reconciled with the local database',
                'severity' => 'info',
            ],
        ];
    }

    private static function alerts(): array
    {
        return [
            [
                'id' => 1,
                'endpoint_id' => 2,
                'title' => 'SQL replication lag exceeded threshold',
                'severity' => 'critical',
                'status' => 'open',
                'created_at' => '2026-05-12T22:24:00+08:00',
                'acknowledged_by' => null,
                'notes' => [],
                'snoozed_until' => null,
            ],
            [
                'id' => 2,
                'endpoint_id' => 4,
                'title' => 'Service monitor stopped reporting',
                'severity' => 'warning',
                'status' => 'snoozed',
                'created_at' => '2026-05-13T05:40:00+08:00',
                'acknowledged_by' => 'Chen Wei',
                'notes' => ['Waiting for plant maintenance window.'],
                'snoozed_until' => '2026-05-13T12:40:00+08:00',
            ],
            [
                'id' => 3,
                'endpoint_id' => 1,
                'title' => 'Patch window completed successfully',
                'severity' => 'info',
                'status' => 'resolved',
                'created_at' => '2026-05-11T23:10:00+08:00',
                'acknowledged_by' => 'Ravi Patel',
                'notes' => ['No rollback required.'],
                'snoozed_until' => null,
            ],
            [
                'id' => 4,
                'endpoint_id' => 5,
                'title' => 'Configuration profile pushed to support pool',
                'severity' => 'info',
                'status' => 'open',
                'created_at' => '2026-05-13T08:10:00+08:00',
                'acknowledged_by' => null,
                'notes' => [],
                'snoozed_until' => null,
            ],
            [
                'id' => 5,
                'endpoint_id' => 3,
                'title' => 'Firmware canary waiting for approval',
                'severity' => 'warning',
                'status' => 'acknowledged',
                'created_at' => '2026-05-13T07:58:00+08:00',
                'acknowledged_by' => 'Mina Lopez',
                'notes' => ['Queued from the monthly rollout queue.'],
                'snoozed_until' => null,
            ],
        ];
    }

    private static function scripts(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Restart Telemetry Stack',
                'description' => 'Restarts the local collector and the dependent service chain.',
                'content' => "systemctl restart sentry-agent\nsystemctl restart telemetry-forwarder",
                'version' => 3,
                'updated_at' => '2026-05-12T21:20:00+08:00',
                'revisions' => [
                    [
                        'at' => '2026-05-12T21:20:00+08:00',
                        'author' => 'Alicia Grant',
                        'content' => "systemctl restart sentry-agent\nsystemctl restart telemetry-forwarder",
                    ],
                    [
                        'at' => '2026-05-09T20:10:00+08:00',
                        'author' => 'Alicia Grant',
                        'content' => "systemctl restart sentry-agent",
                    ],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Disk Pressure Cleanup',
                'description' => 'Clears temporary caches when disk utilization crosses the policy threshold.',
                'content' => "rm -rf /var/tmp/telemetry-cache/*\nfind /opt/sentrydesk/cache -mtime +7 -delete",
                'version' => 1,
                'updated_at' => '2026-05-10T18:05:00+08:00',
                'revisions' => [
                    [
                        'at' => '2026-05-10T18:05:00+08:00',
                        'author' => 'Maya Chen',
                        'content' => "rm -rf /var/tmp/telemetry-cache/*\nfind /opt/sentrydesk/cache -mtime +7 -delete",
                    ],
                ],
            ],
            [
                'id' => 3,
                'name' => 'Firmware Canary Prep',
                'description' => 'Stages a firmware package on the target group before a controlled rollout.',
                'content' => "cp /mnt/packages/firmware.bin /var/lib/sentrydesk/staging/\nsha256sum /var/lib/sentrydesk/staging/firmware.bin",
                'version' => 2,
                'updated_at' => '2026-05-13T07:32:00+08:00',
                'revisions' => [
                    [
                        'at' => '2026-05-13T07:32:00+08:00',
                        'author' => 'Maya Chen',
                        'content' => "cp /mnt/packages/firmware.bin /var/lib/sentrydesk/staging/\nsha256sum /var/lib/sentrydesk/staging/firmware.bin",
                    ],
                    [
                        'at' => '2026-05-11T14:00:00+08:00',
                        'author' => 'Chen Wei',
                        'content' => "cp /mnt/packages/firmware.bin /var/lib/sentrydesk/staging/",
                    ],
                ],
            ],
        ];
    }

    private static function auditEntry(int $id, string $actor, string $action, string $message, array $context = []): array
    {
        return [
            'id' => $id,
            'actor' => $actor,
            'action' => $action,
            'message' => $message,
            'context' => $context,
            'created_at' => match ($id) {
                1 => '2026-05-13T08:00:00+08:00',
                2 => '2026-05-12T17:40:00+08:00',
                3 => '2026-05-11T22:12:00+08:00',
                default => '2026-05-10T09:15:00+08:00',
            },
        ];
    }
}

