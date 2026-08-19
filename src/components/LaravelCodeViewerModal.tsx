import React, { useState } from 'react';
import { X, FileCode, Copy, Check, Folder, Terminal } from 'lucide-react';

interface LaravelCodeViewerModalProps {
  isOpen: boolean;
  onClose: () => void;
}

const LARAVEL_FILES: Record<string, { path: string; code: string }> = {
  'RecommendationService.php': {
    path: 'app/Services/RecommendationService.php',
    code: `<?php

namespace App\\Services;

use App\\Models\\Student;
use App\\Models\\Project;
use App\\Models\\RecommendationHistory;

class RecommendationService
{
    protected GeminiService $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function getRecommendations(int $studentId): array
    {
        $student = Student::with(['user', 'careerGoal', 'subjects', 'skills', 'interests', 'technologies'])->findOrFail($studentId);
        $projects = Project::with(['lecturer.user', 'requiredSkills', 'subjects', 'technologies', 'careerFields'])->where('status', 'open')->get();

        $scoredProjects = [];
        foreach ($projects as $project) {
            $breakdown = $this->calculateMatchingBreakdown($student, $project);
            
            // Formula: Matching Score (0 - 100)
            $totalScore = round(
                ($breakdown['skill_score'] * 0.30) +
                ($breakdown['interest_score'] * 0.20) +
                ($breakdown['academic_score'] * 0.20) +
                ($breakdown['career_score'] * 0.15) +
                ($breakdown['technology_score'] * 0.10) +
                ($breakdown['difficulty_score'] * 0.05),
                2
            );

            $scoredProjects[] = [
                'project' => $project,
                'matching_score' => $totalScore,
                'score_breakdown' => $breakdown,
            ];
        }

        usort($scoredProjects, fn($a, $b) => $b['matching_score'] <=> $a['matching_score']);
        $top5Scored = array_slice($scoredProjects, 0, 5);

        // Call Gemini Service for reasoning
        $aiResult = $this->geminiService->generateExplanations($studentSummary, $projectsSummary);

        return [
            'success' => true,
            'student' => $student,
            'recommendations' => $top5Scored,
            'overall_advice' => $aiResult['overall_advice'] ?? 'Sinh viên có nền tảng học thuật tốt.'
        ];
    }
}`
  },
  'GeminiService.php': {
    path: 'app/Services/GeminiService.php',
    code: `<?php

namespace App\\Services;

use Illuminate\\Support\\Facades\\Http;

class GeminiService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY', '');
    }

    public function generateExplanations(array $studentData, array $topProjects): ?array
    {
        $prompt = $this->buildPrompt($studentData, $topProjects);

        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$this->apiKey}", [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'responseMimeType' => 'application/json',
                ]
            ]);

        if ($response->successful()) {
            return json_decode($response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '{}', true);
        }

        return null;
    }
}`
  },
  'RecommendationController.php': {
    path: 'app/Http/Controllers/Api/RecommendationController.php',
    code: `<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use App\\Services\\RecommendationService;
use Illuminate\\Http\\Request;

class RecommendationController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    public function recommend(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
        ]);

        $result = $this->recommendationService->getRecommendations($validated['student_id']);
        return response()->json($result, 200);
    }
}`
  },
  'DatabaseSeeder.php': {
    path: 'database/seeders/DatabaseSeeder.php',
    code: `<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin account
        // 2. Lecturer accounts
        // 3. Students
        // 4. Subjects, Skills, Technologies, Projects
    }
}`
  },
  'web.php': {
    path: 'routes/web.php',
    code: `<?php

use Illuminate\\Support\\Facades\\Route;

Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard']);
    Route::get('/recommendations', [RecommendationController::class, 'index']);
});

Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->group(function () {
    Route::get('/dashboard', [LecturerController::class, 'dashboard']);
    Route::post('/projects', [LecturerController::class, 'storeProject']);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
});`
  }
};

export const LaravelCodeViewerModal: React.FC<LaravelCodeViewerModalProps> = ({ isOpen, onClose }) => {
  const [selectedFile, setSelectedFile] = useState<string>('RecommendationService.php');
  const [copied, setCopied] = useState<boolean>(false);

  if (!isOpen) return null;

  const currentFileData = LARAVEL_FILES[selectedFile];

  const handleCopy = () => {
    navigator.clipboard.writeText(currentFileData.code);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
      <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-5xl h-[85vh] flex flex-col shadow-2xl overflow-hidden">
        {/* Modal Header */}
        <div className="px-6 py-4 border-b border-sky-100 flex items-center justify-between bg-sky-50/50">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 rounded-xl bg-red-100 text-red-600 border border-red-200 flex items-center justify-center">
              <FileCode className="w-5 h-5" />
            </div>
            <div>
              <h3 className="text-sm font-black text-slate-900 flex items-center gap-2">
                <span>Mã Nguồn Backend Laravel 11 MVC</span>
                <span className="px-2 py-0.5 rounded-lg text-[10px] bg-red-50 text-red-700 border border-red-200 font-mono font-bold">PHP 8.2+</span>
              </h3>
              <p className="text-xs text-slate-500">Cấu trúc mã nguồn chuẩn Service / Repository cho hệ thống</p>
            </div>
          </div>

          <button
            onClick={onClose}
            className="text-slate-400 hover:text-slate-900 p-1.5 rounded-xl hover:bg-slate-100 transition"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Modal Body */}
        <div className="flex-1 flex overflow-hidden">
          {/* File Sidebar */}
          <div className="w-64 border-r border-slate-200 bg-slate-50/70 p-4 space-y-2 text-xs">
            <div className="text-[11px] font-bold text-slate-400 px-3 py-1 uppercase tracking-wider flex items-center gap-1.5">
              <Folder className="w-3.5 h-3.5 text-sky-600" />
              <span>Laravel Structure</span>
            </div>

            {Object.keys(LARAVEL_FILES).map(key => (
              <button
                key={key}
                onClick={() => setSelectedFile(key)}
                className={`w-full text-left px-3 py-2 rounded-xl font-mono transition flex items-center justify-between ${
                  selectedFile === key
                    ? 'bg-sky-600 text-white font-bold shadow-xs'
                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60'
                }`}
              >
                <span>{key}</span>
              </button>
            ))}

            <div className="pt-4 px-3 text-[11px] text-slate-500 space-y-2">
              <div className="font-bold text-slate-700 flex items-center gap-1">
                <Terminal className="w-3.5 h-3.5 text-emerald-600" /> Lệnh Khởi Chạy
              </div>
              <div className="bg-white p-2.5 rounded-xl font-mono border border-slate-200 text-[10px] text-slate-700 leading-relaxed shadow-2xs">
                composer install<br/>
                php artisan migrate --seed<br/>
                php artisan serve
              </div>
            </div>
          </div>

          {/* Code View Area */}
          <div className="flex-1 flex flex-col bg-slate-900">
            <div className="px-4 py-2.5 bg-slate-950 border-b border-slate-800 flex items-center justify-between text-xs">
              <span className="font-mono text-slate-300">{currentFileData.path}</span>
              <button
                onClick={handleCopy}
                className="flex items-center gap-1.5 px-3 py-1 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-lg border border-slate-700 transition font-medium"
              >
                {copied ? <Check className="w-3.5 h-3.5 text-emerald-400" /> : <Copy className="w-3.5 h-3.5" />}
                <span>{copied ? 'Đã sao chép!' : 'Sao chép mã'}</span>
              </button>
            </div>

            <div className="flex-1 p-4 overflow-auto font-mono text-xs text-slate-200 leading-relaxed bg-slate-900">
              <pre>{currentFileData.code}</pre>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};
