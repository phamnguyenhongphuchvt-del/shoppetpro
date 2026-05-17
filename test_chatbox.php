<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\ChatbotController;

// Test the chatbot API
$controller = new ChatbotController();

// Create a mock request
$request = Request::create('/api/chatbox', 'POST', ['message' => 'Xin chào, tôi muốn xem thú cưng']);

// Call the handle method
try {
    $response = $controller->handle($request);
    echo "Response type: " . gettype($response) . "\n";
    if (is_object($response)) {
        echo "Response class: " . get_class($response) . "\n";
        $content = $response->getContent();
        echo "Response content: " . $content . "\n";
    } else {
        echo "Response: " . $response . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}