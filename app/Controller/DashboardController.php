<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DashboardService;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class DashboardController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly DashboardService $dashboard,
    ) {
    }

    public function index(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);
        $filters = $this->filters($request);

        $data = $this->dashboard->build($role, $department, $filters);
        $data['message'] = (string) $request->query('message', '');
        $data['error'] = (string) $request->query('error', '');
        $data['refreshSeconds'] = (int) ($data['settings']['refresh_seconds'] ?? 60);
        $data['query'] = $this->queryScope($request, $filters);
        $data['currentPath'] = '/';

        return $this->view->page('SentryDesk Endpoint Guardian', 'dashboard', $data);
    }
}

