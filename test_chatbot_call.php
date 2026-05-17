<?php

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\ChatbotController;

$request = Request::create('/api/chatbox', 'POST', ['message' => 'phụ kiện']);

$controller = new ChatbotController();
$response = $controller->handle($request);

echo $response->getContent() . "\n";