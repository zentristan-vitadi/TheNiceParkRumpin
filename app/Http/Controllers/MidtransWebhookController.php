<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    /**
     * Handle incoming notification from Midtrans.
     */
    public function handle(Request $request, MidtransService $midtransService): JsonResponse
    {
        $payload = $request->all();
        $result = $midtransService->handleNotification($payload);

        return response()->json($result, $result['success'] ? 200 : 400);
    }
}
