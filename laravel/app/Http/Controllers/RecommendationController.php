<?php

namespace App\Http\Controllers;

use App\Services\RecommendationService;
use App\Models\Project;
use App\Models\Favorite;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    public function index()
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.dashboard')->with('error', 'Hồ sơ sinh viên chưa khởi tạo.');
        }

        $recommendationsData = $this->recommendationService->getRecommendations($student->id);

        return view('student.recommendations', [
            'student' => $student,
            'data' => $recommendationsData,
        ]);
    }

    public function showProject(Project $project)
    {
        $student = Auth::user()->student;
        $isFavorite = $student ? Favorite::where('student_id', $student->id)->where('project_id', $project->id)->exists() : false;
        $activeRegistration = $student ? Registration::where('student_id', $student->id)->where('project_id', $project->id)->whereIn('status', ['pending', 'approved'])->first() : null;

        return view('student.project_detail', [
            'project' => $project->load(['lecturer.user', 'requiredSkills', 'subjects', 'technologies', 'careerFields']),
            'isFavorite' => $isFavorite,
            'activeRegistration' => $activeRegistration,
        ]);
    }
}
