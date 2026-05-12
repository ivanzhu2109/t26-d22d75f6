<?php
declare(strict_types=1);

namespace App\Repository;

final class UserRepository extends AbstractRepository
{
    public function all(): array
    {
        return $this->state()['users'] ?? [];
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $user) {
            if ((int) $user['id'] === $id) {
                return $user;
            }
        }

        return null;
    }

    public function forceReset(int $id): ?array
    {
        return $this->mutate(function (array &$state) use ($id): ?array {
            foreach ($state['users'] as &$user) {
                if ((int) $user['id'] === $id) {
                    $user['password_reset_required'] = true;
                    $user['password_reset_at'] = date('Y-m-d\TH:i:sP');
                    return $user;
                }
            }

            return null;
        });
    }
}

