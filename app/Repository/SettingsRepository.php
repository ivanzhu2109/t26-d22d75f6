<?php
declare(strict_types=1);

namespace App\Repository;

final class SettingsRepository extends AbstractRepository
{
    public function all(): array
    {
        return $this->state()['settings'] ?? [];
    }

    public function update(array $changes): array
    {
        return $this->mutate(function (array &$state) use ($changes): array {
            $state['settings'] = array_replace($state['settings'] ?? [], $changes);
            return $state['settings'];
        });
    }
}

