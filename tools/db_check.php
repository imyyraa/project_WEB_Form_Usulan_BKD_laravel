<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');
$cnt = $db->table('faskes')->count();
echo "COUNT: $cnt\n";
$rows = $db->table('faskes')->select('id','kode_faskes','nama_faskes','tipe_faskes')->limit(10)->get();
foreach($rows as $r){ echo json_encode($r) . "\n"; }
