<?php

namespace App\Http\Controllers;

use App\Models\RecommendationFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) {
            return back()->with('error', 'Chỉ sinh viên mới có thể gửi phản hồi.');
        }

        $student = $user->student;

        $validated = $request->validate([
            'recommendation_history_id' => 'nullable|exists:recommendation_histories,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        RecommendationFeedback::create([
            'student_id' => $student->id,
            'recommendation_history_id' => $validated['recommendation_history_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã gửi phản hồi về chất lượng gợi ý AI!');
    }
}
