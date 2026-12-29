<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Proposal;

$proposal = Proposal::first();
if ($proposal) {
    // Simulate what happens when we set dana_pt to various things
    $proposal->dana_pt = 250000;
    $proposal->save();
    echo "Saved 250000 integer: " . Proposal::find($proposal->id)->dana_pt . "\n";
    
    $proposal->dana_pt = '250000';
    $proposal->save();
    echo "Saved '250000' string: " . Proposal::find($proposal->id)->dana_pt . "\n";
    
    $proposal->dana_pt = 250000.00;
    $proposal->save();
    echo "Saved 250000.00 float: " . Proposal::find($proposal->id)->dana_pt . "\n";
    
    // Simulate parsing
    $input = "250.000";
    echo "Floatval of 250.000: " . floatval($input) . "\n";
    echo "Intval of 250.000: " . intval($input) . "\n";
}
