<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY', '');
    }

    /**
     * Generate AI explanation, reasoning, missing skills breakdown, and learning path for recommendations
     */
    public function generateExplanations(array $studentData, array $topProjects): ?array
    {
        if (empty($this->apiKey)) {
            Log::warning('GEMINI_API_KEY is not configured in .env file.');
            return null;
        }

        try {
            $prompt = $this->buildPrompt($studentData, $topProjects);

            $response = Http::timeout(12)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$this->apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'responseMimeType' => 'application/json',
                    ]
                ]);

            if ($response->successful()) {
                $body = $response->json();
                $text = $body['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if ($text) {
                    return json_decode($text, true);
                }
            }

            Log::error('Gemini API Response Failed: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('GeminiService Exception: ' . $e->getMessage());
            return null;
        }
    }

    private function buildPrompt(array $student, array $projects): string
    {
        $projectsJson = json_encode($projects, JSON_UNESCAPED_UNICODE);
        $studentJson = json_encode($student, JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Bạn là chuyên gia tư vấn đồ án tốt nghiệp ngành Công nghệ thông tin.
Dưới đây là thông tin Hồ sơ sinh viên và Danh sách TOP 5 Đề tài được thuật toán tính toán matching score:

[Thông tin sinh viên]
{$studentJson}

[TOP 5 Đề tài đề xuất]
{$projectsJson}

YÊU CẦU TRẢ VỀ JSON DUY NHẤT VỚI CẤU TRÚC SAU:
{
  "overall_advice": "Đánh giá tổng quan điểm mạnh sinh viên và lời khuyên chiến lược cho đồ án tốt nghiệp.",
  "explanations": [
    {
      "project_id": 1,
      "reason": "Giải thích chi tiết 2-3 câu vì sao đề tài này rất phù hợp với sinh viên dựa trên kỹ năng, điểm môn học và định hướng.",
      "missing_skills_analysis": "Phân tích kỹ năng còn thiếu và cách khắc phục.",
      "recommended_technologies": ["Công nghệ 1", "Công nghệ 2"],
      "learning_path": [
        "1. Bước 1: Ôn tập...",
        "2. Bước 2: Tìm hiểu...",
        "3. Bước 3: Thực nghiệm...",
        "4. Bước 4: Hoàn thiện..."
      ]
    }
  ]
}
Chỉ trả về định dạng JSON hợp lệ, không kèm bất kỳ kí tự Markdown nào ngoài JSON.
PROMPT;
    }
}
