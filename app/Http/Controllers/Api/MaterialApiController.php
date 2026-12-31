<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = LearningMaterial::query()->orderBy('order_index');

        if ($request->filled('grade') && is_numeric($request->input('grade'))) {
            $query->where('grade_level', (int) $request->input('grade'));
        }

        if ($request->filled('category')) {
            $query->where('category', (string) $request->input('category'));
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('letter', 'like', "%{$term}%")
                    ->orWhere('title', 'like', "%{$term}%")
                    ->orWhere('content_text', 'like', "%{$term}%")
                    ->orWhere('example_sentence', 'like', "%{$term}%");
            });
        }

        $materials = $query->get();

        return response()->json([
            'status' => 'ok',
            'total' => $materials->count(),
            'data' => $materials,
        ]);
    }

    public function show(LearningMaterial $material): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'data' => $material,
        ]);
    }
}
