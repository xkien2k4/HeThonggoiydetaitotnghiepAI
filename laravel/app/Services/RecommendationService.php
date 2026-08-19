<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Project;
use App\Models\RecommendationHistory;
use Illuminate\Support\Facades\Log;

class RecommendationService
{
    protected GeminiService $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    /**
     * Generate TOP 5 project recommendations for a given student ID
     */
    public function getRecommendations(int $studentId): array
    {
        $student = Student::with([
            'user',
            'careerGoal',
            'subjects',
            'skills',
            'interests',
            'technologies'
        ])->findOrFail($studentId);

        // Fetch only active, unassigned projects (Section VIII: Exclude assigned/full projects)
        $projects = Project::with([
            'lecturer.user',
            'requiredSkills',
            'subjects',
            'technologies',
            'careerFields'
        ])
        ->whereIn('status', ['active', 'open'])
        ->whereNull('student_id')
        ->whereDoesntHave('registrations', function($q) {
            $q->where('status', 'approved');
        })
        ->get();

        $scoredProjects = [];

        foreach ($projects as $project) {
            $breakdown = $this->calculateMatchingBreakdown($student, $project);
            
            // Formula:
            // matching_score = skill_score * 0.30 + interest_score * 0.20 + academic_score * 0.20 
            //                + career_score * 0.15 + technology_score * 0.10 + difficulty_score * 0.05
            $totalScore = round(
                ($breakdown['skill_score'] * 0.30) +
                ($breakdown['interest_score'] * 0.20) +
                ($breakdown['academic_score'] * 0.20) +
                ($breakdown['career_score'] * 0.15) +
                ($breakdown['technology_score'] * 0.10) +
                ($breakdown['difficulty_score'] * 0.05),
                2
            );

            // Completion Probability formula (PHẦN 6):
            // completion_probability = skill_score * 0.35 + academic_score * 0.25 + technology_score * 0.20 + difficulty_score * 0.20
            $completionProb = round(
                ($breakdown['skill_score'] * 0.35) +
                ($breakdown['academic_score'] * 0.25) +
                ($breakdown['technology_score'] * 0.20) +
                ($breakdown['difficulty_score'] * 0.20),
                2
            );
            $completionProb = min(100, max(0, $completionProb));

            $scoredProjects[] = [
                'project' => $project,
                'matching_score' => $totalScore,
                'completion_probability' => $completionProb,
                'score_breakdown' => $breakdown,
                'matched_skills' => $breakdown['matched_skills'],
                'missing_skills' => $breakdown['missing_skills'],
                'related_subjects' => $breakdown['related_subjects'],
                'matched_technologies' => $breakdown['matched_technologies'],
            ];
        }

        // Sort by matching score descending
        usort($scoredProjects, fn($a, $b) => $b['matching_score'] <=> $a['matching_score']);

        // Take TOP 5
        $top5Scored = array_slice($scoredProjects, 0, 5);

        // Format student profile summary for AI
        $studentSummary = [
            'id' => $student->id,
            'name' => $student->user->name ?? 'Sinh viên',
            'student_code' => $student->student_code,
            'major' => $student->major,
            'gpa' => (float)$student->gpa,
            'preferred_difficulty' => $student->preferred_difficulty,
            'career_goal' => $student->careerGoal->name ?? 'Chưa xác định',
            'skills' => $student->skills->map(fn($s) => $s->name . ' (Cấp độ ' . $s->pivot->level . '/4)')->toArray(),
            'interests' => $student->interests->pluck('name')->toArray(),
            'technologies' => $student->technologies->pluck('name')->toArray(),
            'subject_scores' => $student->subjects->map(fn($sub) => $sub->name . ': ' . $sub->pivot->score . '/10')->toArray(),
        ];

        // Format project summary for AI
        $projectsSummary = array_map(function($item, $index) {
            $p = $item['project'];
            return [
                'rank' => $index + 1,
                'project_id' => $p->id,
                'project_name' => $p->name,
                'category' => $p->category,
                'difficulty' => $p->difficulty,
                'description' => $p->description,
                'matching_score' => $item['matching_score'],
                'matched_skills' => $item['matched_skills'],
                'missing_skills' => $item['missing_skills'],
            ];
        }, $top5Scored, array_keys($top5Scored));

        // Call Gemini Service for AI explanations
        $aiResult = $this->geminiService->generateExplanations($studentSummary, $projectsSummary);
        $aiAvailable = $aiResult !== null;

        // Map AI explanations or generate robust fallback
        $recommendations = [];
        foreach ($top5Scored as $index => $item) {
            $p = $item['project'];
            $aiExp = null;

            if ($aiAvailable && isset($aiResult['explanations'])) {
                foreach ($aiResult['explanations'] as $exp) {
                    if (($exp['project_id'] ?? null) == $p->id) {
                        $aiExp = $exp;
                        break;
                    }
                }
            }

            $defaultReason = "Đề tài {$p->name} có chỉ số phù hợp {$item['matching_score']}% với hồ sơ của bạn. " .
                (!empty($item['matched_skills']) ? "Bạn đã sở hữu các kỹ năng nền tảng quan trọng như: " . implode(', ', $item['matched_skills']) . "." : "Đề tài phù hợp với định hướng phát triển học thuật của bạn.");

            $defaultLearningPath = [
                "1. Ôn tập kỹ năng nền tảng: " . (implode(', ', $item['matched_skills']) ?: $p->category),
                "2. Bổ sung các công nghệ/kỹ năng nâng cao: " . (implode(', ', $item['missing_skills']) ?: "Nghiên cứu tài liệu chuyên sâu"),
                "3. Xây dựng mô hình thử nghiệm (PoC) và kiểm thử chức năng cốt lõi",
                "4. Đóng gói hệ thống, hoàn thiện báo cáo đồ án tốt nghiệp"
            ];

            $recommendations[] = [
                'rank' => $index + 1,
                'project_id' => $p->id,
                'project_code' => $p->code,
                'project_name' => $p->name,
                'description' => $p->description,
                'category' => $p->category,
                'difficulty' => $p->difficulty,
                'lecturer_name' => $p->lecturer->user->name ?? 'Giảng viên',
                'matching_score' => $item['matching_score'],
                'completion_probability' => $item['completion_probability'],
                'score_breakdown' => $item['score_breakdown'],
                'matched_skills' => $item['matched_skills'],
                'missing_skills' => $item['missing_skills'],
                'related_subjects' => $item['related_subjects'],
                'recommended_technologies' => $aiExp['recommended_technologies'] ?? $p->technologies->pluck('name')->toArray(),
                'reason' => $aiExp['reason'] ?? $defaultReason,
                'learning_path' => $aiExp['learning_path'] ?? $defaultLearningPath,
            ];
        }

        // PHẦN 7: Alternative Projects if Top 1 completion_probability < 70%
        $alternativeProjects = [];
        $top1Prob = $recommendations[0]['completion_probability'] ?? 100;
        $needsAlternative = $top1Prob < 70;

        if ($needsAlternative) {
            // Find projects with high completion probability (>70%) and good matching score
            $filteredAlts = array_filter($scoredProjects, function($item) {
                return $item['completion_probability'] >= 70;
            });
            usort($filteredAlts, fn($a, $b) => $b['completion_probability'] <=> $a['completion_probability']);
            $top3Alts = array_slice($filteredAlts, 0, 3);

            foreach ($top3Alts as $alt) {
                $altP = $alt['project'];
                $alternativeProjects[] = [
                    'project_id' => $altP->id,
                    'project_code' => $altP->code,
                    'project_name' => $altP->name,
                    'category' => $altP->category,
                    'difficulty' => $altP->difficulty,
                    'matching_score' => $alt['matching_score'],
                    'completion_probability' => $alt['completion_probability'],
                    'reason' => "Đề tài này có khả năng hoàn thành cao ({$alt['completion_probability']}%) và phù hợp hơn với kỹ năng nền tảng hiện tại của bạn.",
                ];
            }
        }

        $overallAdvice = $aiResult['overall_advice'] ?? "Sinh viên có nền tảng học thuật tốt với GPA {$student->gpa}. Hãy ưu tiên các đề tài phù hợp với kỹ năng có sẵn và bổ sung dần các công nghệ còn thiếu theo lộ trình.";

        $resultPayload = [
            'success' => true,
            'ai_available' => $aiAvailable,
            'overall_advice' => $overallAdvice,
            'needs_alternative' => $needsAlternative,
            'alternative_warning' => $needsAlternative ? "Đề tài Top 1 có thể hơi khó với năng lực hiện tại của bạn (Khả năng hoàn thành: {$top1Prob}%)." : null,
            'alternative_projects' => $alternativeProjects,
            'student' => [
                'id' => $student->id,
                'name' => $student->user->name ?? '',
                'student_code' => $student->student_code,
                'major' => $student->major,
                'gpa' => (float)$student->gpa,
                'career_goal' => $student->careerGoal->name ?? 'Chưa xác định',
            ],
            'recommendations' => $recommendations,
        ];

        // Save history in database
        try {
            RecommendationHistory::create([
                'student_id' => $student->id,
                'matching_score' => $recommendations[0]['matching_score'] ?? 0,
                'completion_probability' => $recommendations[0]['completion_probability'] ?? 0,
                'input_data' => $studentSummary,
                'result_data' => $resultPayload,
            ]);
        } catch (\Exception $e) {
            Log::error('Could not save recommendation history: ' . $e->getMessage());
        }

        return $resultPayload;
    }

    /**
     * PHẦN 8: Find Top 10 matching students for a lecturer's project
     */
    public function findMatchingStudentsForProject(int $projectId): array
    {
        $project = Project::with([
            'requiredSkills',
            'subjects',
            'technologies',
            'careerFields'
        ])->findOrFail($projectId);

        $students = Student::with([
            'user',
            'careerGoal',
            'subjects',
            'skills',
            'interests',
            'technologies'
        ])->get();

        $scoredStudents = [];

        foreach ($students as $student) {
            $breakdown = $this->calculateMatchingBreakdown($student, $project);
            $totalScore = round(
                ($breakdown['skill_score'] * 0.30) +
                ($breakdown['interest_score'] * 0.20) +
                ($breakdown['academic_score'] * 0.20) +
                ($breakdown['career_score'] * 0.15) +
                ($breakdown['technology_score'] * 0.10) +
                ($breakdown['difficulty_score'] * 0.05),
                2
            );

            $completionProb = round(
                ($breakdown['skill_score'] * 0.35) +
                ($breakdown['academic_score'] * 0.25) +
                ($breakdown['technology_score'] * 0.20) +
                ($breakdown['difficulty_score'] * 0.20),
                2
            );

            $explanation = "Sinh viên " . ($student->user->name ?? '') . " đạt chỉ số khớp " . $totalScore . "%. ";
            if (!empty($breakdown['matched_skills'])) {
                $explanation .= "Đã có kỹ năng: " . implode(', ', $breakdown['matched_skills']) . ". ";
            }
            if (!empty($student->careerGoal)) {
                $explanation .= "Định hướng nghề nghiệp: " . $student->careerGoal->name . ".";
            }

            $scoredStudents[] = [
                'student_id' => $student->id,
                'student_name' => $student->user->name ?? 'Sinh viên',
                'student_code' => $student->student_code,
                'major' => $student->major,
                'gpa' => (float)$student->gpa,
                'career_goal' => $student->careerGoal->name ?? 'Chưa xác định',
                'matching_score' => $totalScore,
                'completion_probability' => min(100, max(0, $completionProb)),
                'matched_skills' => $breakdown['matched_skills'],
                'missing_skills' => $breakdown['missing_skills'],
                'explanation' => $explanation,
            ];
        }

        usort($scoredStudents, fn($a, $b) => $b['matching_score'] <=> $a['matching_score']);

        return [
            'project' => [
                'id' => $project->id,
                'code' => $project->code,
                'name' => $project->name,
                'category' => $project->category,
                'difficulty' => $project->difficulty,
            ],
            'top_students' => array_slice($scoredStudents, 0, 10),
        ];
    }

    /**
     * Calculate individual score breakdown for matching algorithm
     */
    private function calculateMatchingBreakdown(Student $student, Project $project): array
    {
        // 1. Skill Score (30%)
        $matchedSkills = [];
        $missingSkills = [];
        $totalSkillPoints = 0;
        $maxSkillPoints = 0;

        $studentSkillMap = [];
        foreach ($student->skills as $sk) {
            $studentSkillMap[$sk->id] = [
                'name' => $sk->name,
                'level' => $sk->pivot->level ?? 1
            ];
        }

        if ($project->requiredSkills->count() > 0) {
            foreach ($project->requiredSkills as $reqSkill) {
                $reqLevel = $reqSkill->pivot->required_level ?? 1;
                $maxSkillPoints += $reqLevel;

                if (isset($studentSkillMap[$reqSkill->id])) {
                    $stLevel = $studentSkillMap[$reqSkill->id]['level'];
                    $gained = min($stLevel, $reqLevel);
                    $totalSkillPoints += $gained;

                    if ($stLevel >= $reqLevel) {
                        $matchedSkills[] = $reqSkill->name;
                    } else {
                        $missingSkills[] = $reqSkill->name . " (Cần cấp " . $reqLevel . ")";
                    }
                } else {
                    $missingSkills[] = $reqSkill->name;
                }
            }
            $skillScore = round(($totalSkillPoints / max(1, $maxSkillPoints)) * 100, 2);
        } else {
            $skillScore = 80; // Default baseline if project has no skill restrictions
        }

        // 2. Interest Score (20%)
        $interestScore = 40;
        $studentInterestNames = $student->interests->pluck('name')->toArray();
        $projectText = strtolower($project->name . ' ' . $project->category . ' ' . $project->description);

        $matchedInterests = 0;
        foreach ($studentInterestNames as $interestName) {
            if (str_contains($projectText, strtolower($interestName))) {
                $matchedInterests++;
            }
        }
        if (count($studentInterestNames) > 0) {
            $interestScore = min(100, 40 + ($matchedInterests / count($studentInterestNames)) * 60);
        }

        // 3. Academic Score (20%)
        $relatedSubjects = [];
        $subjectScores = [];
        $projectSubjects = $project->subjects;

        if ($projectSubjects->count() > 0) {
            foreach ($projectSubjects as $pSub) {
                $stSub = $student->subjects->firstWhere('id', $pSub->id);
                if ($stSub) {
                    $score = $stSub->pivot->score ?? 0;
                    $subjectScores[] = $score;
                    $relatedSubjects[] = $pSub->name . " (" . $score . "/10)";
                } else {
                    $relatedSubjects[] = $pSub->name;
                }
            }
            if (count($subjectScores) > 0) {
                $academicScore = (array_sum($subjectScores) / count($subjectScores)) * 10;
            } else {
                $academicScore = ($student->gpa / 4.0) * 100;
            }
        } else {
            $academicScore = ($student->gpa / 4.0) * 100;
        }
        $academicScore = round(min(100, max(0, $academicScore)), 2);

        // 4. Career Score (15%)
        $careerScore = 40;
        if ($student->career_goal_id) {
            $hasDirectCareerMatch = $project->careerFields->contains('id', $student->career_goal_id);
            if ($hasDirectCareerMatch) {
                $careerScore = 100;
            } else {
                $careerGoalName = strtolower($student->careerGoal->name ?? '');
                if ($careerGoalName && str_contains($projectText, $careerGoalName)) {
                    $careerScore = 80;
                }
            }
        }

        // 5. Technology Score (10%)
        $technologyScore = 50;
        $studentTechNames = $student->technologies->pluck('name')->toArray();
        $projectTechs = $project->technologies;
        $matchedTechs = [];

        if ($projectTechs->count() > 0) {
            $countMatched = 0;
            foreach ($projectTechs as $pTech) {
                if (in_array($pTech->name, $studentTechNames)) {
                    $countMatched++;
                    $matchedTechs[] = $pTech->name;
                }
            }
            $technologyScore = round(($countMatched / $projectTechs->count()) * 100, 2);
        }

        // 6. Difficulty Score (5%)
        $diffLevels = ['easy' => 1, 'medium' => 2, 'hard' => 3, 'very_hard' => 4];
        $prefLevel = $diffLevels[$student->preferred_difficulty] ?? 2;
        $projLevel = $diffLevels[$project->difficulty] ?? 2;
        $diffGap = abs($prefLevel - $projLevel);

        $difficultyScore = match($diffGap) {
            0 => 100,
            1 => 70,
            2 => 40,
            default => 20,
        };

        return [
            'skill_score' => $skillScore,
            'interest_score' => round($interestScore, 2),
            'academic_score' => $academicScore,
            'career_score' => $careerScore,
            'technology_score' => $technologyScore,
            'difficulty_score' => $difficultyScore,
            'matched_skills' => array_values(array_unique($matchedSkills)),
            'missing_skills' => array_values(array_unique($missingSkills)),
            'related_subjects' => array_values(array_unique($relatedSubjects)),
            'matched_technologies' => $matchedTechs,
        ];
    }
}
