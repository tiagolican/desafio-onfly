<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\TravelRequest;
use App\Models\User;
use App\Http\Controllers\TravelRequestController;
use App\Http\Controllers\NotificationController;
use App\Notifications\TravelRequestStatusNotification;

// 🔓 LOGIN (SEM AUTH)
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (!\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        return response()->json(['message' => 'Credenciais inválidas'], 401);
    }

    $user = $request->user();
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]
    ]);
});

// 🔒 ROTAS PROTEGIDAS
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Travel Requests
    Route::get('/travel-requests', [TravelRequestController::class, 'index']);
    Route::post('/travel-requests', [TravelRequestController::class, 'store']);
    Route::get('/travel-requests/{travelRequest}', [TravelRequestController::class, 'show']);
    Route::patch('/travel-requests/{travelRequest}/status', [TravelRequestController::class, 'updateStatus']);
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});

Route::get('/test-notification', function () {

    $user = User::first();
    $travel = TravelRequest::first();

    $user->notify(
        new TravelRequestStatusNotification($travel)
    );

    return response()->json([
        'message' => 'Notificação enviada'
    ]);
});
