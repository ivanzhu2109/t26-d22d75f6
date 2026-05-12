<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\PatchPolicyRepository;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class PatchPolicyController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly PatchPolicyRepository $policies,
    ) {
    }

    public function index(Request $request): Response
    {
        return $this->view->page('Patch Policies', 'patch_policies', [
            'role' => $this->role($request),
            'department' => $this->department($request),
            'query' => $this->queryScope($request),
            'currentPath' => '/patch-policies',
            'policies' => $this->policies->all(),
        ]);
    }
}

