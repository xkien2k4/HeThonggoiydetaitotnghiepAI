<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RecommendationService;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * POST /api/recommend
     * Request: { "student_id": 1 }
     */
    public function recommend(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
        ]);

        try {
            $result = $this->recommendationService->getRecommendations($validated['student_id']);
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Không thể tính toán gợi ý đề tài: ' . $e->getMessage(),
            ], 500);
        }
    }
}
