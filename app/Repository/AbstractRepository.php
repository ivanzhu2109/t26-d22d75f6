<?php
declare(strict_types=1);

namespace App\Repository;

use App\Support\JsonStore;

abstract class AbstractRepository
{
    public function __construct(protected readonly JsonStore $store)
    {
    }

    protected function state(): array
    {
        return $this->store->load();
    }

    protected function mutate(callable $callback): mixed
    {
        return $this->store->mutate($callback);
    }

    protected function data(array $state, string $key, array $fallback = []): array
    {
        $value = $state[$key] ?? $fallback;
        return is_array($value) ? $value : $fallback;
    }
}

