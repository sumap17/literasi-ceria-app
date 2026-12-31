<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HandwritingAiService;
use Illuminate\Http\JsonResponse;

class HandwritingApiController extends Controller
{
    public function status(HandwritingAiService $aiService): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'ai' => $aiService->status(),
        ]);
    }
}
