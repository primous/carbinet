<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$dbConnection = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? 'sqlite';
$dbDatabase = $_ENV['DB_DATABASE'] ?? $_SERVER['DB_DATABASE'] ?? '/tmp/database.sqlite';

if ($dbConnection === 'sqlite' && str_starts_with((string) $dbDatabase, '/tmp/')) {
    $needsMigration = ! file_exists($dbDatabase) || filesize($dbDatabase) === 0;
    if ($needsMigration) {
        @touch($dbDatabase);
        $kernel = $app->make(Kernel::class);
        $kernel->bootstrap();
        $kernel->call('migrate', ['--force' => true, '--seed' => true]);
    }
}

$app->handleRequest(Request::capture());
