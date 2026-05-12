<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\AuditService;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class AuditController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): Response
    {
        $role = $this->role($request);
        if ($role !== 'super-admin') {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        return $this->view->page('Audit Trail', 'audit', [
            'role' => $role,
            'department' => $this->department($request),
            'query' => $this->queryScope($request),
            'currentPath' => '/audit',
            'entries' => $this->audit->all(),
        ]);
    }

    public function export(Request $request): Response
    {
        $role = $this->role($request);
        if ($role !== 'super-admin') {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        return Response::csv($this->audit->exportCsv(), 'audit-trail.csv');
    }
}

