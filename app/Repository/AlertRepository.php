<?php
declare(strict_types=1);

namespace App\Repository;

final class AlertRepository extends AbstractRepository
{
    public function all(string $role = 'super-admin', string $department = '', array $filters = []): array
    {
        $alerts = $this->state()['alerts'] ?? [];
        $endpointRepo = new EndpointRepository($this->store);
        $endpoints = $endpointRepo->all($role, $department);
        $visibleEndpointIds = array_column($endpoints, 'id');

        $visible = array_values(array_filter($alerts, function (array $alert) use ($role, $department, $visibleEndpointIds): bool {
            if ($role === 'technician' && !in_array($alert['endpoint_id'], $visibleEndpointIds, true)) {
                return false;
            }

            return true;
        }));

        if (($filters['severity'] ?? '') !== '') {
            $visible = array_values(array_filter($visible, fn (array $alert): bool => $alert['severity'] === $filters['severity']));
        }

        if (($filters['status'] ?? '') !== '') {
            $visible = array_values(array_filter($visible, fn (array $alert): bool => $alert['status'] === $filters['status']));
        }

        usort($visible, fn (array $a, array $b): int => strcmp((string) $b['created_at'], (string) $a['created_at']));
        return $visible;
    }

    public function recent(string $role = 'super-admin', string $department = '', int $limit = 5): array
    {
        return array_slice($this->all($role, $department), 0, $limit);
    }

    public function find(int $id): ?array
    {
        foreach (($this->state()['alerts'] ?? []) as $alert) {
            if ((int) $alert['id'] === $id) {
                return $alert;
            }
        }

        return null;
    }

    public function updateStatus(int $id, string $status, ?string $note = null, ?string $actor = null, ?int $snoozeHours = null): ?array
    {
        return $this->mutate(function (array &$state) use ($id, $status, $note, $actor, $snoozeHours): ?array {
            foreach ($state['alerts'] as &$alert) {
                if ((int) $alert['id'] === $id) {
                    $alert['status'] = $status;
                    if ($actor !== null) {
                        $alert['acknowledged_by'] = $actor;
                    }
                    if ($note !== null && $note !== '') {
                        $alert['notes'][] = $note;
                    }
                    if ($status === 'snoozed') {
                        $hours = $snoozeHours ?? 1;
                        $alert['snoozed_until'] = date('Y-m-d\TH:i:sP', time() + ($hours * 3600));
                    }
                    return $alert;
                }
            }

            return null;
        });
    }

    public function create(array $payload): array
    {
        return $this->mutate(function (array &$state) use ($payload): array {
            $nextId = empty($state['alerts']) ? 1 : (max(array_column($state['alerts'], 'id')) + 1);
            $payload['id'] = $nextId;
            $state['alerts'][] = $payload;
            return $payload;
        });
    }
}
