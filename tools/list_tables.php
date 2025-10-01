<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');
$tables = $db->select('SHOW TABLES');
echo "Tables:\n";
print_r($tables);
echo "\nMigrations entries:\n";
$ms = [];
try{ $ms = $db->table('migrations')->get(); } catch (Exception $e) { echo "migrations table not found: " . $e->getMessage() . "\n"; }
print_r($ms);
