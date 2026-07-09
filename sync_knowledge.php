<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

$data = DB::table('knowledge')->get();
foreach($data as $k) {
    if(empty($k->isi)) continue;
    echo 'Sending: ' . $k->judul . "\n";
    try {
        $res = Http::post('http://127.0.0.1:8002/add-knowledge', [
            'title' => $k->judul,
            'content' => "Judul: {$k->judul}\nKategori: {$k->kategori}\n---\n{$k->isi}",
            'category' => $k->kategori
        ]);
        echo $res->body() . "\n";
    } catch (\Exception $e) {
        echo 'Error: ' . $e->getMessage() . "\n";
    }
}
echo "Done.\n";
