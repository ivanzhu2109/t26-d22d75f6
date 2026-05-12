<?php
declare(strict_types=1);

namespace App\Service;

use App\Repository\AuditRepository;

final class AuditService
{
    public function __construct(private readonly AuditRepository $audit)
    {
    }

    public function record(string $actor, string $action, string $message, array $context = []): array
    {
        return $this->audit->append($actor, $action, $message, $context);
    }

    public function all(): array
    {
        return $this->audit->all();
    }

    public function exportCsv(): string
    {
        return $this->audit->exportCsv();
    }
}

