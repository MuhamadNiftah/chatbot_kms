<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$start = microtime(true);
$request = Illuminate\Http\Request::capture();
$app->instance('request', $request);

// start session
$session = $app->make('session');
$session->start();
echo "Session start: " . (microtime(true) - $start) . "\n";

$start2 = microtime(true);
$session->regenerate();
echo "Session regenerate: " . (microtime(true) - $start2) . "\n";

// check sessions table count
$count = Illuminate\Support\Facades\DB::table('sessions')->count();
echo "Sessions table count: $count\n";
