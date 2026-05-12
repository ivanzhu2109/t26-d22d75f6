<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Application;
use App\Support\Request;

$app = new Application();
$response = $app->handle(Request::fromGlobals());
$response->send();

