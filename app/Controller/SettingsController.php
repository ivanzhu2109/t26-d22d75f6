<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\SettingsRepository;
use App\Service\AuditService;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class SettingsController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly SettingsRepository $settings,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);

        return $this->view->page('System Settings', 'settings', [
            'role' => $role,
            'department' => $department,
            'query' => $this->queryScope($request),
            'currentPath' => '/settings',
            'settings' => $this->settings->all(),
            'message' => (string) $request->query('message', ''),
            'error' => (string) $request->query('error', ''),
        ]);
    }

    public function save(Request $request): Response
    {
        $role = $this->role($request);
        if ($role !== 'super-admin') {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        $changes = [
            'heartbeat_threshold' => (int) $request->body('heartbeat_threshold', 95),
            'retry_limit' => (int) $request->body('retry_limit', 3),
            'session_minutes' => (int) $request->body('session_minutes', 30),
            'retention_days' => (int) $request->body('retention_days', 365),
            'canary_percent' => (int) $request->body('canary_percent', 10),
            'rollback_threshold' => (int) $request->body('rollback_threshold', 20),
            'maintenance_window' => trim((string) $request->body('maintenance_window', '00:00 - 04:00')),
            'refresh_seconds' => max(15, (int) $request->body('refresh_seconds', 60)),
        ];

        $saved = $this->settings->update($changes);
        $this->audit->record($this->actorName($role), 'settings_update', 'Updated local platform settings', $saved);

        return Response::redirect(url_for('/settings', $this->queryScope($request, ['message' => 'Settings saved'])));
    }
}

