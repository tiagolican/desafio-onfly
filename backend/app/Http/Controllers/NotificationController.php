<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * Retorna a lista de notificações do usuário autenticado paginada.
     */
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->unreadNotifications()
            ->latest()
            ->paginate(10);

        return response()->json($notifications);
    }

    /**
     * Marca uma notificação específica como lida.
     */
   public function markAsRead(Request $request, string $id): JsonResponse
   {
       $notification = $request->user()
           ->unreadNotifications()
           ->where('id', $id)
           ->first();

       if (!$notification) {
           return response()->json(['error' => 'Notificação não encontrada'], 404);
       }

       $notification->markAsRead();

       return response()->json(['success' => true]);
   }
}
