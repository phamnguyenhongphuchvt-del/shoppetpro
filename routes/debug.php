<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

// Debug route để kiểm tra QR payload
Route::get('/debug/qr/{orderId}', function($orderId) {
    $order = \App\Models\Order::find($orderId);
    
    if (!$order) {
        return response()->json(['error' => 'Order not found'], 404);
    }

    $controller = new Controller();
    $qrData = $controller->buildPaymentQrData($order);
    $qrUrl = $controller->buildPaymentQrUrl($order);

    return response()->json([
        'order_id' => $order->id,
        'payment_code' => $order->payment_code,
        'amount' => $order->total,
        'qr_data_payload' => $qrData,
        'qr_url' => $qrUrl,
        'bank_code' => config('payment.bank.code'),
        'account' => config('payment.bank.account_number'),
        'holder' => config('payment.bank.account_holder'),
    ]);
})->name('debug.qr');
