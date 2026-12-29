<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$triggers = Illuminate\Support\Facades\DB::select('SHOW TRIGGERS');
print_r($triggers);
