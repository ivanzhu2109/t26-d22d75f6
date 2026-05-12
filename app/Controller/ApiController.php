<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\AlertRepository;
use App\Repository\EndpointRepository;
use App\Repository\PatchPolicyRepository;
use App\Repository\ScriptRepository;
use App\Repository\SettingsRepository;
use App\Repository\UserRepository;
use App\Service\DashboardService;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class ApiController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly DashboardService $dashboard,
        private readonly EndpointRepository $endpoints,
        private readonly AlertRepository $alerts,
        private readonly ScriptRepository $scripts,
        private readonly SettingsRepository $settings,
        private readonly UserRepository $users,
        private readonly PatchPolicyRepository $patchPolicies,
    ) {
    }

    public function dashboard(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);
        $filters = $this->filters($request);
        $data = $this->dashboard->build($role, $department, $filters);
        $data['query'] = $this->queryScope($request, $filters);

        return Response::json([
            'summary' => $data['summary'],
            'summaryHtml' => $this->view->render('partials/dashboard_cards', $data),
            'tableHtml' => $this->view->render('partials/endpoint_table', $data),
            'alertsHtml' => $this->view->render('partials/alert_feed', $data),
            'message' => 'Dashboard refreshed from local storage',
            'refreshSeconds' => (int) ($data['settings']['refresh_seconds'] ?? 60),
        ]);
    }

    public function endpoints(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);
        $filters = $this->filters($request);

        return Response::json([
            'endpoints' => $this->endpoints->all($role, $department, $filters),
            'summary' => $this->endpoints->summary($this->endpoints->all($role, $department, $filters)),
        ]);
    }

    public function endpoint(Request $request): Response
    {
        $endpoint = $this->endpoints->find((int) $request->query('id', 0));
        if ($endpoint === null) {
            return Response::json(['error' => 'Endpoint not found'], 404);
        }

        return Response::json(['endpoint' => $endpoint]);
    }

    public function alerts(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);
        $filters = $this->filters($request);

        return Response::json([
            'alerts' => $this->alerts->all($role, $department, [
                'severity' => $filters['severity'],
                'status' => $filters['alert_status'],
            ]),
        ]);
    }

    public function scripts(Request $request): Response
    {
        return Response::json([
            'scripts' => $this->scripts->all(),
        ]);
    }

    public function settings(Request $request): Response
    {
        return Response::json([
            'settings' => $this->settings->all(),
        ]);
    }

    public function users(Request $request): Response
    {
        return Response::json([
            'users' => $this->users->all(),
        ]);
    }

    public function patchPolicies(Request $request): Response
    {
        return Response::json([
            'patchPolicies' => $this->patchPolicies->all(),
        ]);
    }
}
