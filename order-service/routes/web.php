<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

// Health check
Route::get('/', function () {
    return response()->json([
        'service' => 'Order Service',
        'status' => 'running',
        'timestamp' => now()
    ]);
});

// Get all orders
Route::get('/orders', function () {
    $orders = [
        ['id' => 1, 'user_id' => 1, 'product' => 'Laptop', 'amount' => 1200],
        ['id' => 2, 'user_id' => 2, 'product' => 'Phone', 'amount' => 800],
        ['id' => 3, 'user_id' => 1, 'product' => 'Mouse', 'amount' => 25],
    ];
    
    return response()->json($orders);
});

// Get single order with user details (microservice communication)
Route::get('/orders/{id}', function ($id) {
    $orders = [
        1 => ['id' => 1, 'user_id' => 1, 'product' => 'Laptop', 'amount' => 1200],
        2 => ['id' => 2, 'user_id' => 2, 'product' => 'Phone', 'amount' => 800],
        3 => ['id' => 3, 'user_id' => 1, 'product' => 'Mouse', 'amount' => 25],
    ];
    
    if (!isset($orders[$id])) {
        return response()->json(['error' => 'Order not found'], 404);
    }
    
    $order = $orders[$id];
    
    // Call User Service to get user details
    try {
        $userServiceUrl = env('USER_SERVICE_URL', 'http://user-service:8000');
        $response = Http::timeout(5)->get("{$userServiceUrl}/users/{$order['user_id']}");
        
        if ($response->successful()) {
            $order['user'] = $response->json();
        } else {
            $order['user'] = ['error' => 'User not found'];
        }
    } catch (\Exception $e) {
        $order['user'] = ['error' => 'User service unavailable'];
    }
    
    return response()->json($order);
});
