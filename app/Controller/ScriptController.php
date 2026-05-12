<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\ScriptRepository;
use App\Service\AuditService;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class ScriptController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly ScriptRepository $scripts,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);
        $scripts = $this->scripts->all();
        $selectedId = (int) $request->query('id', $scripts[0]['id'] ?? 0);
        $selected = $this->scripts->find($selectedId) ?? ($scripts[0] ?? null);

        return $this->view->page('Script Editor', 'scripts', [
            'role' => $role,
            'department' => $department,
            'query' => $this->queryScope($request),
            'currentPath' => '/scripts',
            'formAction' => url_for('/scripts', array_merge($this->queryScope($request), ['id' => $selected['id'] ?? 0])),
            'scripts' => $scripts,
            'selected' => $selected,
            'message' => (string) $request->query('message', ''),
            'error' => (string) $request->query('error', ''),
        ]);
    }

    public function save(Request $request): Response
    {
        $role = $this->role($request);
        if ($role === 'viewer') {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        $id = (int) $request->body('id', 0);
        $content = trim((string) $request->body('content', ''));
        $author = $this->actorName($role);

        $script = $this->scripts->saveRevision($id, $content, $author);
        if ($script === null) {
            return Response::redirect(url_for('/scripts', $this->queryScope($request, ['error' => 'Script not found'])));
        }

        $this->audit->record($author, 'script_save', 'Updated remediation script ' . $script['name'], [
            'script_id' => $id,
            'version' => $script['version'],
        ]);

        return Response::redirect(url_for('/scripts', $this->queryScope($request, ['id' => $id, 'message' => 'Script saved'])));
    }
}
