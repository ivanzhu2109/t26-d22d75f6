<?php
declare(strict_types=1);

namespace App\Controller;

use App\Support\Request;

abstract class AbstractController
{
    protected function role(Request $request): string
    {
        $role = (string) $request->query('role', 'super-admin');
        return in_array($role, ['super-admin', 'admin', 'technician', 'viewer'], true) ? $role : 'super-admin';
    }

    protected function department(Request $request): string
    {
        return (string) $request->query('department', 'Network');
    }

    protected function filters(Request $request): array
    {
        return [
            'status' => (string) $request->query('status', ''),
            'os' => (string) $request->query('os', ''),
            'department_filter' => (string) $request->query('department_filter', ''),
            'sort' => (string) $request->query('sort', 'last_seen'),
            'direction' => (string) $request->query('direction', 'desc'),
            'severity' => (string) $request->query('severity', ''),
            'alert_status' => (string) $request->query('alert_status', ''),
        ];
    }

    protected function actorName(string $role): string
    {
        return match ($role) {
            'super-admin' => 'Maya Chen',
            'admin' => 'Alicia Grant',
            'technician' => 'Ravi Patel',
            'viewer' => 'Sara Holt',
            default => 'System',
        };
    }

    protected function queryScope(Request $request, array $extra = []): array
    {
        return array_merge([
            'role' => $this->role($request),
            'department' => $this->department($request),
        ], $extra);
    }
}
