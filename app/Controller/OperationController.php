<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\AuditService;
use App\Service\OperationService;
use App\Support\Request;
use App\Support\Response;

final class OperationController extends AbstractController
{
    public function __construct(
        private readonly OperationService $operations,
        private readonly AuditService $audit,
    ) {
    }

    public function execute(Request $request): Response
    {
        $role = $this->role($request);
        if ($role === 'viewer') {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        $actor = $this->actorName($role);
        $result = $this->operations->execute($request->allBody(), $actor, $role);

        if (($result['ok'] ?? false) !== true) {
            return Response::redirect(url_for('/', $this->queryScope($request, ['error' => (string) ($result['message'] ?? 'Operation failed')])));
        }

        $this->audit->record($actor, 'operation_queue', (string) $result['message'], [
            'endpoint_id' => $result['endpoint']['id'] ?? null,
            'action' => $request->body('action', ''),
            'plan' => $result['plan'] ?? [],
        ]);

        return Response::redirect(url_for('/', $this->queryScope($request, ['message' => (string) $result['message']])));
    }
}

