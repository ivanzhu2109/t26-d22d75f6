<?php
declare(strict_types=1);

namespace App\Repository;

final class AuditRepository extends AbstractRepository
{
    public function all(): array
    {
        $entries = $this->state()['audit_log'] ?? [];
        usort($entries, fn (array $a, array $b): int => strcmp((string) $b['created_at'], (string) $a['created_at']));
        return $entries;
    }

    public function append(string $actor, string $action, string $message, array $context = []): array
    {
        return $this->mutate(function (array &$state) use ($actor, $action, $message, $context): array {
            $nextId = empty($state['audit_log']) ? 1 : (max(array_column($state['audit_log'], 'id')) + 1);
            $entry = [
                'id' => $nextId,
                'actor' => $actor,
                'action' => $action,
                'message' => $message,
                'context' => $context,
                'created_at' => date('Y-m-d\TH:i:sP'),
            ];
            $state['audit_log'][] = $entry;
            return $entry;
        });
    }

    public function exportCsv(): string
    {
        $rows = $this->all();
        $buffer = fopen('php://temp', 'r+');
        fputcsv($buffer, ['id', 'created_at', 'actor', 'action', 'message', 'context']);

        foreach ($rows as $row) {
            fputcsv($buffer, [
                $row['id'],
                $row['created_at'],
                $row['actor'],
                $row['action'],
                $row['message'],
                json_encode($row['context'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
            ]);
        }

        rewind($buffer);
        return (string) stream_get_contents($buffer);
    }
}

