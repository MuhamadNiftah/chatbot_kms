<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$start = microtime(true);
$user = \App\Models\User::first();
echo "Get User: " . (microtime(true) - $start) . " seconds\n";

$start = microtime(true);
$user->updated_at = now();
$user->save();
echo "Update User: " . (microtime(true) - $start) . " seconds\n";
