<?php
declare(strict_types=1);

namespace App\Repository;

final class EndpointRepository extends AbstractRepository
{
    public function departments(): array
    {
        $departments = array_column($this->state()['endpoints'] ?? [], 'department');
        $departments = array_values(array_unique(array_filter($departments)));
        sort($departments);

        return $departments;
    }

    public function all(string $role = 'super-admin', string $department = '', array $filters = []): array
    {
        $endpoints = $this->state()['endpoints'] ?? [];
        $visible = array_values(array_filter($endpoints, function (array $endpoint) use ($role, $department): bool {
            if ($role !== 'technician') {
                return true;
            }

            return $department !== '' && $endpoint['department'] === $department;
        }));

        if (($filters['status'] ?? '') !== '') {
            $visible = array_values(array_filter($visible, fn (array $endpoint): bool => $endpoint['status'] === $filters['status']));
        }

        if (($filters['os'] ?? '') !== '') {
            $visible = array_values(array_filter($visible, fn (array $endpoint): bool => strtolower($endpoint['os_type']) === strtolower($filters['os'])));
        }

        if (($filters['department_filter'] ?? '') !== '') {
            $visible = array_values(array_filter($visible, fn (array $endpoint): bool => $endpoint['department'] === $filters['department_filter']));
        }

        $sort = $filters['sort'] ?? 'last_seen';
        $direction = strtolower((string) ($filters['direction'] ?? 'desc')) === 'asc' ? 1 : -1;

        usort($visible, function (array $a, array $b) use ($sort, $direction): int {
            $left = $a[$sort] ?? '';
            $right = $b[$sort] ?? '';

            if ($sort === 'last_seen') {
                $left = strtotime((string) $left) ?: 0;
                $right = strtotime((string) $right) ?: 0;
            }

            if ($left === $right) {
                return 0;
            }

            return $left < $right ? -1 * $direction : 1 * $direction;
        });

        return $visible;
    }

    public function find(int $id): ?array
    {
        foreach (($this->state()['endpoints'] ?? []) as $endpoint) {
            if ((int) $endpoint['id'] === $id) {
                return $endpoint;
            }
        }

        return null;
    }

    public function summary(array $endpoints): array
    {
        $total = count($endpoints);
        $online = count(array_filter($endpoints, fn (array $endpoint): bool => $endpoint['status'] === 'online'));
        $offline = count(array_filter($endpoints, fn (array $endpoint): bool => $endpoint['status'] === 'offline'));
        $criticalAlerts = count(array_filter($this->state()['alerts'] ?? [], fn (array $alert): bool => $alert['severity'] === 'critical' && in_array($alert['endpoint_id'], array_column($endpoints, 'id'), true)));
        $deployed = count(array_filter($endpoints, fn (array $endpoint): bool => $endpoint['patch_status'] === 'deployed'));

        return [
            'total' => $total,
            'online' => $online,
            'offline' => $offline,
            'critical_alerts' => $criticalAlerts,
            'patch_compliance' => $total > 0 ? (int) round(($deployed / $total) * 100) : 0,
        ];
    }

    public function distinctOS(): array
    {
        $values = array_column($this->state()['endpoints'] ?? [], 'os_type');
        $values = array_values(array_unique(array_filter($values)));
        sort($values);
        return $values;
    }

    public function patchCompliance(array $endpoints): array
    {
        $counts = [
            'pending' => 0,
            'deployed' => 0,
            'failed' => 0,
            'rolled_back' => 0,
        ];

        foreach ($endpoints as $endpoint) {
            if (isset($counts[$endpoint['patch_status']])) {
                $counts[$endpoint['patch_status']]++;
            }
        }

        return $counts;
    }

    public function update(int $id, callable $callback): ?array
    {
        return $this->mutate(function (array &$state) use ($id, $callback): ?array {
            foreach ($state['endpoints'] as &$endpoint) {
                if ((int) $endpoint['id'] === $id) {
                    $callback($endpoint);
                    $endpoint['version'] = (int) ($endpoint['version'] ?? 0) + 1;
                    return $endpoint;
                }
            }

            return null;
        });
    }
}
