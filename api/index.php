<?php

use Illuminate\Http\Request;

$url = $_SERVER['DATABASE_URL_UNPOOLED'] ?? $_ENV['DATABASE_URL_UNPOOLED'] ?? getenv('DATABASE_URL_UNPOOLED');
if ($url) {
    // Supply the Neon endpoint to libpq builds without SNI support.
    $endpoint = explode('.', parse_url($url, PHP_URL_HOST))[0];
    if (preg_match('/^ep-[a-z0-9-]+$/', $endpoint)) {
        putenv('PGOPTIONS=endpoint='.$endpoint);
    }
    $_SERVER['DB_URL'] = $_ENV['DB_URL'] = $url;
}

if (!getenv('DB_URL') && empty($_ENV['DB_URL']) && empty($_SERVER['DB_URL'])) {
    header('Content-Type: text/html; charset=utf-8');
    require __DIR__.'/../resources/views/preview.php';
    exit;
}

define('LARAVEL_START', microtime(true));
foreach (['views', 'cache', 'sessions'] as $dir) {
    $path = '/tmp/framework/'.$dir;
    if (!is_dir($path)) {
        @mkdir($path, 0700, true);
    }
}
$_SERVER['HTTPS'] = 'on';
$_SERVER['SERVER_PORT'] = 443;
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->useStoragePath('/tmp');
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!Illuminate\Support\Facades\Schema::hasTable('duties')) {
    Illuminate\Support\Facades\DB::transaction(function () {
        Illuminate\Support\Facades\DB::select('select pg_advisory_xact_lock(125901)');
        if (!Illuminate\Support\Facades\Schema::hasTable('duties')) {
            $result = Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            if ($result !== 0) {
                throw new RuntimeException('Database initialization failed');
            }
        }
    });
}
$app->handleRequest(Request::capture());