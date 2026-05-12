<?php
declare(strict_types=1);

namespace App;

use App\Controller\AlertController;
use App\Controller\ApiController;
use App\Controller\AuditController;
use App\Controller\DashboardController;
use App\Controller\EndpointController;
use App\Controller\OperationController;
use App\Controller\PatchPolicyController;
use App\Controller\ScriptController;
use App\Controller\SettingsController;
use App\Controller\UserController;
use App\Repository\AlertRepository;
use App\Repository\AuditRepository;
use App\Repository\EndpointRepository;
use App\Repository\OperationRepository;
use App\Repository\PatchPolicyRepository;
use App\Repository\ScriptRepository;
use App\Repository\SettingsRepository;
use App\Repository\UserRepository;
use App\Service\AuditService;
use App\Service\DashboardService;
use App\Service\OperationService;
use App\Support\Autoloader;
use App\Support\JsonStore;
use App\Support\Request;
use App\Support\Response;
use App\Support\Router;
use App\Support\SeedData;
use App\Support\View;

final class Application
{
    private Router $router;

    public function __construct()
    {
        $root = dirname(__DIR__);
        $store = new JsonStore($root . '/storage/runtime/database.json', static fn (): array => SeedData::make());
        $view = new View(__DIR__ . '/View/templates');

        $endpointRepository = new EndpointRepository($store);
        $alertRepository = new AlertRepository($store);
        $scriptRepository = new ScriptRepository($store);
        $settingsRepository = new SettingsRepository($store);
        $userRepository = new UserRepository($store);
        $patchPolicyRepository = new PatchPolicyRepository($store);
        $auditRepository = new AuditRepository($store);
        $operationRepository = new OperationRepository($store);

        $auditService = new AuditService($auditRepository);
        $dashboardService = new DashboardService(
            $endpointRepository,
            $alertRepository,
            $patchPolicyRepository,
            $settingsRepository,
            $scriptRepository,
            $userRepository,
        );
        $operationService = new OperationService(
            $endpointRepository,
            $alertRepository,
            $operationRepository,
            $settingsRepository,
        );

        $dashboardController = new DashboardController($view, $dashboardService);
        $endpointController = new EndpointController($view, $endpointRepository, $alertRepository);
        $alertController = new AlertController($view, $alertRepository, $endpointRepository, $auditService);
        $scriptController = new ScriptController($view, $scriptRepository, $auditService);
        $settingsController = new SettingsController($view, $settingsRepository, $auditService);
        $userController = new UserController($view, $userRepository, $auditService);
        $patchPolicyController = new PatchPolicyController($view, $patchPolicyRepository);
        $auditController = new AuditController($view, $auditService);
        $operationController = new OperationController($operationService, $auditService);
        $apiController = new ApiController(
            $view,
            $dashboardService,
            $endpointRepository,
            $alertRepository,
            $scriptRepository,
            $settingsRepository,
            $userRepository,
            $patchPolicyRepository,
        );

        $this->router = new Router();
        $this->router->get('/', [$dashboardController, 'index']);
        $this->router->get('/endpoint', [$endpointController, 'show']);
        $this->router->get('/alerts', [$alertController, 'index']);
        $this->router->post('/alerts/action', [$alertController, 'action']);
        $this->router->get('/scripts', [$scriptController, 'index']);
        $this->router->post('/scripts/save', [$scriptController, 'save']);
        $this->router->get('/settings', [$settingsController, 'index']);
        $this->router->post('/settings/save', [$settingsController, 'save']);
        $this->router->get('/users', [$userController, 'index']);
        $this->router->post('/users/reset', [$userController, 'forceReset']);
        $this->router->get('/patch-policies', [$patchPolicyController, 'index']);
        $this->router->get('/audit', [$auditController, 'index']);
        $this->router->get('/audit/export.csv', [$auditController, 'export']);
        $this->router->post('/operations/execute', [$operationController, 'execute']);

        $this->router->get('/api/dashboard', [$apiController, 'dashboard']);
        $this->router->get('/api/endpoints', [$apiController, 'endpoints']);
        $this->router->get('/api/endpoint', [$apiController, 'endpoint']);
        $this->router->get('/api/alerts', [$apiController, 'alerts']);
        $this->router->get('/api/scripts', [$apiController, 'scripts']);
        $this->router->get('/api/settings', [$apiController, 'settings']);
        $this->router->get('/api/users', [$apiController, 'users']);
        $this->router->get('/api/patch-policies', [$apiController, 'patchPolicies']);
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request);
    }
}

