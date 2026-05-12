<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\AlertRepository;
use App\Repository\EndpointRepository;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;

final class EndpointController extends AbstractController
{
    public function __construct(
        private readonly View $view,
        private readonly EndpointRepository $endpoints,
        private readonly AlertRepository $alerts,
    ) {
    }

    public function show(Request $request): Response
    {
        $role = $this->role($request);
        $department = $this->department($request);
        $id = (int) $request->query('id', 0);
        $endpoint = $this->endpoints->find($id);

        if ($endpoint === null) {
            return Response::html('<h1>Endpoint not found</h1>', 404);
        }

        if ($role === 'technician' && $department !== '' && $endpoint['department'] !== $department) {
            return Response::html('<h1>Access denied</h1>', 403);
        }

        $history = $endpoint['uptime_history'] ?? [];
        $peak = max(array_map(fn (array $item): float => (float) $item['percent'], $history)) ?: 100.0;
        $series = array_map(function (array $item) use ($peak): array {
            return [
                'date' => $item['date'],
                'percent' => $item['percent'],
                'height' => max(8, (int) round(((float) $item['percent'] / $peak) * 100)),
            ];
        }, $history);

        $data = [
            'endpoint' => $endpoint,
            'role' => $role,
            'department' => $department,
            'query' => $this->queryScope($request),
            'currentPath' => '/endpoint',
            'formAction' => url_for('/endpoint', array_merge($this->queryScope($request), ['id' => $id])),
            'alerts' => array_values(array_filter($this->alerts->all($role, $department), fn (array $alert): bool => (int) $alert['endpoint_id'] === $id)),
            'series' => $series,
        ];

        return $this->view->page('Endpoint Detail - ' . $endpoint['hostname'], 'endpoint', $data);
    }
}
