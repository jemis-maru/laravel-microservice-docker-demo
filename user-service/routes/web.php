<?php

use Illuminate\Support\Facades\Route;

// Health check
Route::get('/', function () {
    return response()->json([
        'service' => 'User Service',
        'status' => 'running',
        'timestamp' => now()
    ]);
});

// Get all users
Route::get('/users', function () {
    $users = [
        ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'],
        ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com'],
        ['id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@example.com'],
    ];
    
    return response()->json($users);
});

// Get single user
Route::get('/users/{id}', function ($id) {
    $users = [
        1 => ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'],
        2 => ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com'],
        3 => ['id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@example.com'],
    ];
    
    if (isset($users[$id])) {
        return response()->json($users[$id]);
    }
    
    return response()->json(['error' => 'User not found'], 404);
});
