<?php
declare(strict_types=1);

namespace App\Support;

final class JsonStore
{
    public function __construct(
        private readonly string $runtimePath,
        private readonly \Closure $seedFactory,
    ) {
    }

    public function load(): array
    {
        $this->ensureRuntimeFile();

        $decoded = json_decode((string) file_get_contents($this->runtimePath), true);
        if (!is_array($decoded)) {
            $decoded = ($this->seedFactory)();
            $this->save($decoded);
        }

        return $decoded;
    }

    public function save(array $data): void
    {
        $dir = dirname($this->runtimePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        file_put_contents(
            $this->runtimePath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
        );
    }

    public function mutate(callable $callback): mixed
    {
        $state = $this->load();
        $result = $callback($state);
        $this->save($state);
        return $result;
    }

    private function ensureRuntimeFile(): void
    {
        if (is_file($this->runtimePath)) {
            return;
        }

        $dir = dirname($this->runtimePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $seed = ($this->seedFactory)();
        file_put_contents(
            $this->runtimePath,
            json_encode($seed, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
        );
    }
}

