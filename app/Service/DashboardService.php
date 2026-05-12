<?php
declare(strict_types=1);

namespace App\Service;

use App\Repository\AlertRepository;
use App\Repository\EndpointRepository;
use App\Repository\PatchPolicyRepository;
use App\Repository\SettingsRepository;
use App\Repository\ScriptRepository;
use App\Repository\UserRepository;

final class DashboardService
{
    public function __construct(
        private readonly EndpointRepository $endpoints,
        private readonly AlertRepository $alerts,
        private readonly PatchPolicyRepository $patchPolicies,
        private readonly SettingsRepository $settings,
        private readonly ScriptRepository $scripts,
        private readonly UserRepository $users,
    ) {
    }

    public function build(string $role, string $department, array $filters = []): array
    {
        $endpoints = $this->endpoints->all($role, $department, $filters);
        $summary = $this->endpoints->summary($endpoints);

        return [
            'role' => $role,
            'department' => $department,
            'filters' => $filters,
            'endpoints' => $endpoints,
            'summary' => $summary,
            'alerts' => $this->alerts->recent($role, $department, 6),
            'patchPolicies' => $this->patchPolicies->all(),
            'settings' => $this->settings->all(),
            'scripts' => $this->scripts->all(),
            'users' => $this->users->all(),
            'departments' => $this->endpoints->departments(),
            'osTypes' => $this->endpoints->distinctOS(),
            'patchCounts' => $this->endpoints->patchCompliance($endpoints),
        ];
    }
}

