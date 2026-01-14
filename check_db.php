<?php
try {
    require 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';
    $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
    
    $results = \Illuminate\Support\Facades\DB::select('SELECT id, name, image FROM products LIMIT 10');
    
    echo "=== PRODUCTS DATABASE CHECK ===\n";
    echo "Total products found: " . count($results) . "\n\n";
    
    foreach ($results as $row) {
        echo "ID: " . $row->id . 
             " | Name: " . substr($row->name, 0, 30) . 
             " | Image: " . ($row->image ? $row->image : 'NULL') . "\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
