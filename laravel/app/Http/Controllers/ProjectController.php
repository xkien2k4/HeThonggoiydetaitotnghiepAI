<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function show(Project $project)
    {
        $project->load([
            'lecturer.user',
            'requiredSkills',
            'subjects',
            'technologies',
            'careerFields',
            'registrations' => function($q) {
                $q->where('status', 'approved');
            }
        ]);

        $student = Auth::check() && Auth::user()->isStudent() ? Auth::user()->student : null;

        return view('projects.show', compact('project', 'student'));
    }

    public function analyze(Project $project, RecommendationService $recommendationService)
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) {
            return back()->with('error', 'Chỉ sinh viên mới có thể sử dụng chức năng Phân tích AI.');
        }

        $student = $user->student;
        $recommendationResult = $recommendationService->getRecommendations($student->id);

        $specificAnalysis = null;
        if (!empty($recommendationResult['recommendations'])) {
            foreach ($recommendationResult['recommendations'] as $rec) {
                if ($rec['project_id'] == $project->id) {
                    $specificAnalysis = $rec;
                    break;
                }
            }
        }

        return view('projects.show', [
            'project' => $project,
            'student' => $student,
            'analysis' => $specificAnalysis,
        ]);
    }
}
