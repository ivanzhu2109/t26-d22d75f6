<?php
declare(strict_types=1);

namespace App\Repository;

final class OperationRepository extends AbstractRepository
{
    public function all(): array
    {
        $operations = $this->state()['operations'] ?? [];
        usort($operations, fn (array $a, array $b): int => strcmp((string) $b['created_at'], (string) $a['created_at']));
        return $operations;
    }

    public function record(array $payload): array
    {
        return $this->mutate(function (array &$state) use ($payload): array {
            $nextId = empty($state['operations']) ? 1 : (max(array_column($state['operations'], 'id')) + 1);
            $payload['id'] = $nextId;
            $payload['created_at'] = $payload['created_at'] ?? date('Y-m-d\TH:i:sP');
            $state['operations'][] = $payload;
            return $payload;
        });
    }
}

