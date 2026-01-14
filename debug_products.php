<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

$products = \App\Models\Product::limit(10)->get();
echo "Total products: " . $products->count() . "\n\n";

foreach($products as $p) {
    echo "ID: " . $p->id . 
         " | Name: " . $p->name . 
         " | Image: " . ($p->image ?: 'NULL') . "\n";
}
