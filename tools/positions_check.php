<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');
echo 'FASKES COUNT: ' . $db->table('faskes')->count() . "\n";
$ps = $db->table('faskes_positions')->where('faskes_id',1)->get();
foreach($ps as $p) { echo json_encode($p) . "\n"; }
