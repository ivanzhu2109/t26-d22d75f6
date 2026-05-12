<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\AlertRepository;
use App\Repository\EndpointRepository;
use App\Service\AuditService;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class AlertController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly AlertRepository $alerts,
        private readonly EndpointRepository $endpoints,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);
        $filters = $this->filters($request);
        $alerts = $this->alerts->all($role, $department, [
            'severity' => $filters['severity'],
            'status' => $filters['alert_status'],
        ]);

        $items = array_map(function (array $alert) use ($role, $department): array {
            $endpoint = $this->endpoints->find((int) $alert['endpoint_id']);
            return $alert + [
                'endpoint' => $endpoint,
                'visible_to_technician' => $role !== 'technician' || ($endpoint !== null && $endpoint['department'] === $department),
            ];
        }, $alerts);

        return $this->view->page('Alert Center', 'alerts', [
            'role' => $role,
            'department' => $department,
            'query' => $this->queryScope($request, $filters),
            'currentPath' => '/alerts',
            'alerts' => $items,
            'message' => (string) $request->query('message', ''),
            'error' => (string) $request->query('error', ''),
        ]);
    }

    public function action(Request $request): Response
    {
        $role = $this->role($request);
        if ($role === 'viewer') {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        $id = (int) $request->body('id', 0);
        $status = (string) $request->body('status', 'acknowledged');
        $note = trim((string) $request->body('note', ''));
        $hours = (int) $request->body('snooze_hours', 1);
        $actor = $this->actorName($role);

        $updated = $this->alerts->updateStatus(
            $id,
            $status,
            $note !== '' ? $note : null,
            $actor,
            $status === 'snoozed' ? max(1, $hours) : null,
        );

        if ($updated === null) {
            return Response::redirect(url_for('/alerts', $this->queryScope($request, ['error' => 'Alert not found'])));
        }

        $this->audit->record($actor, 'alert_' . $status, 'Alert #' . $id . ' moved to ' . $status, [
            'alert_id' => $id,
            'note' => $note,
            'hours' => $hours,
        ]);

        return Response::redirect(url_for('/alerts', $this->queryScope($request, ['message' => 'Alert #' . $id . ' updated'])));
    }
}

