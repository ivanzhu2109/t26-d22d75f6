<?php
declare(strict_types=1);

namespace App\Service;

use App\Repository\AlertRepository;
use App\Repository\EndpointRepository;
use App\Repository\OperationRepository;
use App\Repository\SettingsRepository;

final class OperationService
{
    public function __construct(
        private readonly EndpointRepository $endpoints,
        private readonly AlertRepository $alerts,
        private readonly OperationRepository $operations,
        private readonly SettingsRepository $settings,
    ) {
    }

    public function execute(array $input, string $actor, string $role): array
    {
        $endpointId = (int) ($input['endpoint_id'] ?? 0);
        $action = (string) ($input['action'] ?? 'reboot');
        $endpoint = $this->endpoints->find($endpointId);
        if ($endpoint === null) {
            return [
                'ok' => false,
                'message' => 'Endpoint not found.',
            ];
        }

        $settings = $this->settings->all();
        $plan = $this->buildPlan($action, $endpoint, $input, $settings);
        $operation = $this->operations->record([
            'endpoint_id' => $endpointId,
            'actor' => $actor,
            'role' => $role,
            'action' => $action,
            'status' => 'queued',
            'plan' => $plan,
        ]);

        $this->alerts->create([
            'endpoint_id' => $endpointId,
            'title' => strtoupper(str_replace('_', ' ', $action)) . ' queued for ' . $endpoint['hostname'],
            'severity' => $action === 'firmware_upgrade' ? 'warning' : 'info',
            'status' => 'open',
            'created_at' => date('Y-m-d\TH:i:sP'),
            'acknowledged_by' => null,
            'notes' => [$actor . ' submitted the operation from the dashboard.'],
            'snoozed_until' => null,
        ]);

        return [
            'ok' => true,
            'operation' => $operation,
            'endpoint' => $endpoint,
            'plan' => $plan,
            'message' => ucfirst(str_replace('_', ' ', $action)) . ' queued for ' . $endpoint['hostname'] . '.',
        ];
    }

    private function buildPlan(string $action, array $endpoint, array $input, array $settings): array
    {
        return match ($action) {
            'firmware_upgrade' => [
                'type' => 'canary_rollout',
                'steps' => [
                    'Stage firmware on ' . $endpoint['hostname'],
                    'Deploy to ' . (int) ($settings['canary_percent'] ?? 10) . '% of the target group',
                    'Pause for health verification',
                    'Rollback automatically if failure rate exceeds ' . (int) ($settings['rollback_threshold'] ?? 20) . '%',
                    'Retry up to ' . (int) ($settings['retry_limit'] ?? 3) . ' times at 10-minute intervals',
                ],
            ],
            'push_config' => [
                'type' => 'config_change',
                'key' => (string) ($input['config_key'] ?? 'heartbeat_interval'),
                'value' => (string) ($input['config_value'] ?? '60'),
                'steps' => [
                    'Validate parameters',
                    'Apply configuration to ' . $endpoint['hostname'],
                    'Write change record to the audit log',
                ],
            ],
            'service_stop', 'service_start' => [
                'type' => 'service_control',
                'service' => (string) ($input['service_name'] ?? 'sentry-agent'),
                'steps' => [
                    'Check current service state',
                    ucfirst(str_replace('_', ' ', $action)) . ' on ' . $endpoint['hostname'],
                    'Confirm telemetry recovered',
                ],
            ],
            default => [
                'type' => 'endpoint_action',
                'steps' => [
                    'Validate operator permissions',
                    ucfirst(str_replace('_', ' ', $action)) . ' on ' . $endpoint['hostname'],
                    'Record the result in the local audit log',
                ],
            ],
        };
    }
}

