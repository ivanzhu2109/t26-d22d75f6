<?php
declare(strict_types=1);

namespace App\Repository;

final class ScriptRepository extends AbstractRepository
{
    public function all(): array
    {
        $scripts = $this->state()['scripts'] ?? [];
        usort($scripts, fn (array $a, array $b): int => strcmp((string) $b['updated_at'], (string) $a['updated_at']));
        return $scripts;
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $script) {
            if ((int) $script['id'] === $id) {
                return $script;
            }
        }

        return null;
    }

    public function saveRevision(int $id, string $content, string $author): ?array
    {
        return $this->mutate(function (array &$state) use ($id, $content, $author): ?array {
            foreach ($state['scripts'] as &$script) {
                if ((int) $script['id'] === $id) {
                    $revision = [
                        'at' => date('Y-m-d\TH:i:sP'),
                        'author' => $author,
                        'content' => $content,
                    ];
                    array_unshift($script['revisions'], $revision);
                    $script['revisions'] = array_slice($script['revisions'], 0, 10);
                    $script['content'] = $content;
                    $script['updated_at'] = $revision['at'];
                    $script['version'] = (int) ($script['version'] ?? 0) + 1;
                    return $script;
                }
            }

            return null;
        });
    }
}

