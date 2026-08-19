<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Skill;
use App\Models\Interest;
use App\Models\Technology;
use App\Models\CareerGoal;
use App\Models\Favorite;
use App\Models\Registration;
use App\Models\Project;
use App\Models\ProjectChangeRequest;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = Auth::user()->student->load([
            'careerGoal',
            'skills',
            'subjects',
            'interests',
            'technologies'
        ]);

        $favorites = Favorite::with('project.lecturer.user')
            ->where('student_id', $student->id)
            ->get();

        $registrations = Registration::with('project.lecturer.user')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.dashboard', [
            'student' => $student,
            'favorites' => $favorites,
            'registrations' => $registrations,
        ]);
    }

    public function showProfile()
    {
        $student = Auth::user()->student->load(['skills', 'subjects', 'interests', 'technologies']);
        $allSkills = Skill::all();
        $allSubjects = Subject::all();
        $allInterests = Interest::all();
        $allTechnologies = Technology::all();
        $allCareerGoals = CareerGoal::all();

        return view('student.profile', compact(
            'student', 'allSkills', 'allSubjects', 'allInterests', 'allTechnologies', 'allCareerGoals'
        ));
    }

    public function updateProfile(Request $request)
    {
        $student = Auth::user()->student;

        $validated = $request->validate([
            'major' => 'required|string|max:255',
            'gpa' => 'required|numeric|min:0|max:4.00',
            'preferred_difficulty' => 'required|in:easy,medium,hard,very_hard',
            'career_goal_id' => 'nullable|exists:career_goals,id',
            'skills' => 'array',
            'skill_levels' => 'array',
            'subjects' => 'array',
            'subject_scores' => 'array',
            'interests' => 'array',
            'technologies' => 'array',
        ]);

        $student->update([
            'major' => $validated['major'],
            'gpa' => $validated['gpa'],
            'preferred_difficulty' => $validated['preferred_difficulty'],
            'career_goal_id' => $validated['career_goal_id'] ?? null,
        ]);

        // Sync Skills with levels
        if (isset($validated['skills'])) {
            $skillSyncData = [];
            foreach ($validated['skills'] as $skillId) {
                $level = $validated['skill_levels'][$skillId] ?? 1;
                $skillSyncData[$skillId] = ['level' => (int)$level];
            }
            $student->skills()->sync($skillSyncData);
        }

        // Sync Subjects with scores
        if (isset($validated['subjects'])) {
            $subjectSyncData = [];
            foreach ($validated['subjects'] as $subId) {
                $score = $validated['subject_scores'][$subId] ?? 7.0;
                $subjectSyncData[$subId] = ['score' => (float)$score];
            }
            $student->subjects()->sync($subjectSyncData);
        }

        // Sync Interests
        $student->interests()->sync($validated['interests'] ?? []);

        // Sync Technologies
        $student->technologies()->sync($validated['technologies'] ?? []);

        return redirect()->route('student.dashboard')->with('success', 'Cập nhật hồ sơ năng lực thành công!');
    }

    public function toggleFavorite(Project $project)
    {
        $student = Auth::user()->student;
        $exists = Favorite::where('student_id', $student->id)->where('project_id', $project->id)->first();

        if ($exists) {
            $exists->delete();
            return back()->with('success', 'Đã bỏ đề tài khỏi danh sách yêu thích.');
        } else {
            Favorite::create([
                'student_id' => $student->id,
                'project_id' => $project->id,
            ]);
            return back()->with('success', 'Đã lưu đề tài vào danh sách yêu thích.');
        }
    }

    public function registerProject(Request $request, Project $project)
    {
        $student = Auth::user()->student;

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $project, $student) {
            $project = Project::where('id', $project->id)->lockForUpdate()->first();

            // Check 1: Is project assigned or closed or inactive
            if ($project->student_id !== null || in_array($project->status, ['assigned', 'completed', 'cancelled'])) {
                return back()->with('error', 'Đề tài đã được phân công cho sinh viên khác.');
            }

            // Check 2: Does student already have an approved registration
            $hasApproved = Registration::where('student_id', $student->id)
                ->where('status', 'approved')
                ->exists();

            if ($hasApproved) {
                return back()->with('error', 'Bạn đã được phân công 01 đề tài chính thức. Không thể đăng ký thêm đề tài khác.');
            }

            // Check 3: Does student already have a pending registration
            $hasPending = Registration::where('student_id', $student->id)
                ->where('status', 'pending')
                ->exists();

            if ($hasPending) {
                return back()->with('error', 'Bạn chỉ được đăng ký 01 đề tài tại một thời điểm. Vui lòng chờ kết quả duyệt đơn đăng ký hiện tại.');
            }

            Registration::create([
                'student_id' => $student->id,
                'project_id' => $project->id,
                'status' => 'pending',
                'note' => $request->input('note', 'Đăng ký qua Hệ thống Gợi ý AI'),
                'registered_at' => now(),
                'applied_at' => now(),
            ]);

            if ($project->status === 'active' || $project->status === 'open') {
                $project->update(['status' => 'pending']);
            }

            // Notify Lecturer
            try {
                \App\Models\Notification::create([
                    'user_id' => $project->lecturer->user_id,
                    'title' => 'Yêu cầu đăng ký đề tài mới 📩',
                    'message' => "Sinh viên {$student->user->name} ({$student->student_code}) đã gửi đơn đăng ký đề tài '{$project->name}'.",
                    'type' => 'info',
                ]);
            } catch (\Exception $e) {
                // Ignore
            }

            return back()->with('success', 'Đã gửi yêu cầu đăng ký đề tài! Vui lòng chờ Giảng viên phê duyệt.');
        });
    }

    public function cancelRegistration(Registration $registration)
    {
        $student = Auth::user()->student;

        if ($registration->student_id !== $student->id) {
            return back()->with('error', 'Không có quyền thực hiện thao tác.');
        }

        if ($registration->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy đăng ký khi trạng thái đang Chờ duyệt (Pending).');
        }

        $registration->update(['status' => 'cancelled']);

        ActivityLogService::log('cancel_registration', 'Student', "Hủy yêu cầu đăng ký đề tài ID: {$registration->project_id}");

        return back()->with('success', 'Đã hủy yêu cầu đăng ký đề tài thành công.');
    }

    public function storeChangeRequest(Request $request)
    {
        $student = Auth::user()->student;

        $validated = $request->validate([
            'requested_project_id' => 'required|exists:projects,id',
            'reason' => 'required|string|min:10',
        ]);

        // Check current project
        $currentRegistration = Registration::where('student_id', $student->id)
            ->where('status', 'approved')
            ->first();

        if (!$currentRegistration && $student->assignedProject === null) {
            // Also check project assigned directly
            $assignedProject = Project::where('student_id', $student->id)->first();
            if (!$assignedProject) {
                return back()->with('error', 'Bạn chưa được phân công đề tài nào nên không thể gửi yêu cầu đổi đề tài.');
            }
            $currentProjectId = $assignedProject->id;
        } else {
            $currentProjectId = $currentRegistration ? $currentRegistration->project_id : $student->assignedProject->id;
        }

        if ($currentProjectId == $validated['requested_project_id']) {
            return back()->with('error', 'Đề tài muốn đổi trùng với đề tài hiện tại.');
        }

        // Check if pending request exists
        $hasPending = ProjectChangeRequest::where('student_id', $student->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return back()->with('error', 'Bạn đang có một yêu cầu xin đổi đề tài đang chờ xử lý.');
        }

        // Check requested project availability
        $requestedProject = Project::findOrFail($validated['requested_project_id']);
        if ($requestedProject->student_id !== null || !in_array($requestedProject->status, ['available', 'active', 'open'])) {
            return back()->with('error', 'Đề tài mong muốn đổi hiện không khả dụng hoặc đã được phân công cho sinh viên khác.');
        }

        $changeRequest = ProjectChangeRequest::create([
            'student_id' => $student->id,
            'current_project_id' => $currentProjectId,
            'requested_project_id' => $requestedProject->id,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        // Notify Lecturers
        try {
            \App\Models\Notification::create([
                'user_id' => $requestedProject->lecturer->user_id,
                'title' => 'Yêu cầu xin đổi đề tài 🔄',
                'message' => "Sinh viên {$student->user->name} ({$student->student_code}) đã gửi đơn xin đổi sang đề tài '{$requestedProject->name}'.",
                'type' => 'info',
            ]);
        } catch (\Exception $e) {}

        ActivityLogService::log('change_project_request', 'Student', "Gửi yêu cầu xin đổi đề tài sang '{$requestedProject->name}'");

        return back()->with('success', 'Đã gửi yêu cầu xin đổi đề tài thành công! Vui lòng chờ Giảng viên phê duyệt.');
    }

    public function changeRequests()
    {
        $student = Auth::user()->student;
        $changeRequests = ProjectChangeRequest::with(['currentProject.lecturer.user', 'requestedProject.lecturer.user'])
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $availableProjects = Project::with('lecturer.user')
            ->whereIn('status', ['available', 'active', 'open'])
            ->whereNull('student_id')
            ->get();

        return view('student.change-request', compact('student', 'changeRequests', 'availableProjects'));
    }

    public function myProject()
    {
        $student = Auth::user()->student;

        $activeRegistration = Registration::with(['project.lecturer.user', 'project.technologies'])
            ->where('student_id', $student->id)
            ->whereIn('status', ['pending', 'approved', 'rejected'])
            ->latest()
            ->first();

        $allRegistrations = Registration::with('project.lecturer.user')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.my-project', compact('student', 'activeRegistration', 'allRegistrations'));
    }

    public function compareProjects(Request $request)
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }
        $ids = array_filter(array_map('intval', (array)$ids));
        $ids = array_slice($ids, 0, 3);

        $projects = Project::with(['lecturer.user', 'requiredSkills', 'technologies', 'careerFields'])
            ->whereIn('id', $ids)
            ->get();

        return view('student.compare', compact('projects'));
    }

    public function projects(Request $request)
    {
        $query = Project::with(['lecturer.user', 'assignedStudent.user', 'requiredSkills', 'technologies'])
            ->whereIn('status', ['active', 'open', 'pending', 'assigned']);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('code', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        $projects = $query->paginate(10);
        $categories = Project::distinct()->pluck('category')->filter();

        return view('student.projects', compact('projects', 'categories'));
    }

    public function history()
    {
        $student = Auth::user()->student;
        $histories = $student->recommendationHistories()->latest()->get();

        return view('student.history', compact('histories'));
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->latest()->get();
        $user->notifications()->where('is_read', false)->update(['is_read' => true]);

        return view('student.notifications', compact('notifications'));
    }

    public function favorites()
    {
        $student = Auth::user()->student;
        $favorites = Favorite::with('project.lecturer.user')
            ->where('student_id', $student->id)
            ->get();
        $registrations = Registration::with('project.lecturer.user')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.dashboard', compact('student', 'favorites', 'registrations'));
    }

    public function registrations()
    {
        $student = Auth::user()->student;
        $favorites = Favorite::with('project.lecturer.user')
            ->where('student_id', $student->id)
            ->get();
        $registrations = Registration::with('project.lecturer.user')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.dashboard', compact('student', 'favorites', 'registrations'));
    }
}
