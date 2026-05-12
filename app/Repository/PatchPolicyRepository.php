<?php
declare(strict_types=1);

namespace App\Repository;

final class PatchPolicyRepository extends AbstractRepository
{
    public function all(): array
    {
        $policies = $this->state()['patch_policies'] ?? [];
        usort($policies, fn (array $a, array $b): int => strcmp($a['name'], $b['name']));
        return $policies;
    }
}

