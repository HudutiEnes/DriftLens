<?php
// Quick debug: just check what the index returns
// Let's use artisan tinker with the response
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Use the test helpers directly
$response = \Illuminate\Foundation\Testing\TestingHelpers::actingAs(
    App\Models\User::factory()->create()
)->get('/resources');

file_put_contents('/tmp/resource_debug.html', $response->getContent());
echo "Response length: " . strlen($response->getContent()) . "\n";
// Print first 500 chars
echo substr($response->getContent(), 0, 500);
