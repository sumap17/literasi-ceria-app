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
        $query = LearningMaterial::query()->orderBy('urutan');

        if ($request->filled('grade') && is_numeric($request->input('grade'))) {
            $query->where('tingkat_kelas', (int) $request->input('grade'));
        }

        if ($request->filled('category')) {
            $query->where('kategori', (string) $request->input('category'));
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('huruf', 'like', "%{$term}%")
                    ->orWhere('judul', 'like', "%{$term}%")
                    ->orWhere('teks_materi', 'like', "%{$term}%")
                    ->orWhere('contoh_kalimat', 'like', "%{$term}%");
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
