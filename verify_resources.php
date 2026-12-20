<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo "Total resources: " . App\Models\Resource::count() . PHP_EOL;
echo "Users: " . App\Models\User::count() . PHP_EOL;
