<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\AuditService;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class UserController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly UserRepository $users,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);

        return $this->view->page('Users and RBAC', 'users', [
            'role' => $role,
            'department' => $department,
            'query' => $this->queryScope($request),
            'currentPath' => '/users',
            'users' => $this->users->all(),
            'message' => (string) $request->query('message', ''),
            'error' => (string) $request->query('error', ''),
        ]);
    }

    public function forceReset(Request $request): Response
    {
        $role = $this->role($request);
        if ($role !== 'super-admin') {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        $id = (int) $request->body('id', 0);
        $user = $this->users->forceReset($id);
        if ($user === null) {
            return Response::redirect(url_for('/users', $this->queryScope($request, ['error' => 'User not found'])));
        }

        $actor = $this->actorName($role);
        $this->audit->record($actor, 'password_reset', 'Flagged password reset for ' . $user['name'], [
            'user_id' => $id,
        ]);

        return Response::redirect(url_for('/users', $this->queryScope($request, ['message' => $user['name'] . ' requires a password reset'])));
    }
}

