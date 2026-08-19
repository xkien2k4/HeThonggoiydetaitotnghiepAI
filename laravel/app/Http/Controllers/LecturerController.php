<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Registration;
use App\Models\ProjectChangeRequest;
use App\Models\Notification;
use App\Services\ActivityLogService;
use App\Models\Skill;
use App\Models\Subject;
use App\Models\Technology;
use App\Models\CareerGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LecturerController extends Controller
{
    public function dashboard()
    {
        $lecturer = Auth::user()->lecturer;

        $projects = Project::where('lecturer_id', $lecturer->id)
            ->withCount(['registrations as pending_count' => function($q) {
                $q->where('status', 'pending');
            }])
            ->withCount(['registrations as approved_count' => function($q) {
                $q->where('status', 'approved');
            }])
            ->get();

        $pendingRegistrations = Registration::with(['student.user', 'project'])
            ->whereHas('project', function($q) use ($lecturer) {
                $q->where('lecturer_id', $lecturer->id);
            })
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('lecturer.dashboard', compact('lecturer', 'projects', 'pendingRegistrations'));
    }

    public function createProject()
    {
        $skills = Skill::all();
        $subjects = Subject::all();
        $technologies = Technology::all();
        $careerGoals = CareerGoal::all();

        return view('lecturer.projects.create', compact('skills', 'subjects', 'technologies', 'careerGoals'));
    }

    public function storeProject(Request $request)
    {
        $lecturer = Auth::user()->lecturer;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:projects,code',
            'category' => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard,very_hard',
            'max_students' => 'required|integer|min:1|max:1',
            'description' => 'required|string',
            'skills' => 'array',
            'skill_levels' => 'array',
            'subjects' => 'array',
            'technologies' => 'array',
            'career_fields' => 'array',
        ]);

        $project = Project::create([
            'lecturer_id' => $lecturer->id,
            'code' => $validated['code'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'max_students' => 1,
            'description' => $validated['description'],
            'status' => 'active',
        ]);

        if (!empty($validated['skills'])) {
            $skillData = [];
            foreach ($validated['skills'] as $sId) {
                $skillData[$sId] = ['required_level' => $validated['skill_levels'][$sId] ?? 1];
            }
            $project->requiredSkills()->sync($skillData);
        }

        $project->subjects()->sync($validated['subjects'] ?? []);
        $project->technologies()->sync($validated['technologies'] ?? []);
        $project->careerFields()->sync($validated['career_fields'] ?? []);

        return redirect()->route('lecturer.dashboard')->with('success', 'Đã thêm mới đề tài thành công!');
    }

    public function reviewRegistration(Request $request, Registration $registration)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'rejection_reason' => 'required_if:action,reject|nullable|string',
            'note' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $registration) {
            $registration = Registration::where('id', $registration->id)->lockForUpdate()->first();
            $project = Project::where('id', $registration->project_id)->lockForUpdate()->first();
            $student = $registration->student;

            if ($request->action === 'approve') {
                // Check 1: Project must not be assigned to another student
                if ($project->student_id !== null || $project->status === 'assigned') {
                    return back()->with('error', 'Đề tài này đã được phân công cho sinh viên khác.');
                }

                // Check 2: Student must not already have an approved registration
                $hasApproved = Registration::where('student_id', $student->id)
                    ->where('status', 'approved')
                    ->where('id', '!=', $registration->id)
                    ->exists();

                if ($hasApproved) {
                    return back()->with('error', 'Sinh viên này đã được phân công một đề tài khác trước đó.');
                }

                // Update registration
                $registration->update([
                    'status' => 'approved',
                    'note' => $request->note ?? 'Giảng viên đã phê duyệt đề tài.',
                    'reviewed_at' => now(),
                    'approved_at' => now(),
                ]);

                // Update project -> assigned
                $project->update([
                    'status' => 'assigned',
                    'student_id' => $student->id,
                    'assigned_at' => now(),
                ]);

                // Automatically reject other pending registrations for this project
                $otherPendings = Registration::where('project_id', $project->id)
                    ->where('id', '!=', $registration->id)
                    ->where('status', 'pending')
                    ->get();

                foreach ($otherPendings as $other) {
                    $other->update([
                        'status' => 'rejected',
                        'rejection_reason' => 'Đề tài đã được phân công cho sinh viên khác.',
                        'reviewed_at' => now(),
                        'rejected_at' => now(),
                    ]);
                    try {
                        Notification::create([
                            'user_id' => $other->student->user_id,
                            'title' => 'Đơn đăng ký đề tài bị từ chối ⚠️',
                            'message' => "Đề tài '{$project->name}' đã được phân công cho sinh viên khác.",
                            'type' => 'warning',
                        ]);
                    } catch (\Exception $e) {}
                }

                // Send success notification to approved student
                try {
                    Notification::create([
                        'user_id' => $student->user_id,
                        'title' => 'Đăng ký đề tài được phê duyệt! 🎉',
                        'message' => "Chúc mừng! Đơn đăng ký đề tài '{$project->name}' của bạn đã được phê duyệt chính thức.",
                        'type' => 'success',
                    ]);
                } catch (\Exception $e) {}

                return back()->with('success', 'Đã duyệt đề tài cho sinh viên thành công!');
            } else {
                // Reject registration
                if (empty($request->rejection_reason)) {
                    return back()->with('error', 'Bắt buộc nhập lý do từ chối khi không chấp nhận đơn đăng ký.');
                }

                $registration->update([
                    'status' => 'rejected',
                    'rejection_reason' => $request->rejection_reason,
                    'note' => $request->note ?? 'Từ chối đăng ký.',
                    'reviewed_at' => now(),
                    'rejected_at' => now(),
                ]);

                // Check if project has other pending registrations; if not, reset status to active
                $hasOtherPending = Registration::where('project_id', $project->id)
                    ->where('status', 'pending')
                    ->exists();

                if (!$hasOtherPending && $project->status === 'pending') {
                    $project->update(['status' => 'active']);
                }

                // Send rejection notification to student
                try {
                    Notification::create([
                        'user_id' => $student->user_id,
                        'title' => 'Đơn đăng ký đề tài bị từ chối ⚠️',
                        'message' => "Đơn đăng ký đề tài '{$project->name}' của bạn đã bị từ chối. Lý do: {$request->rejection_reason}",
                        'type' => 'danger',
                    ]);
                } catch (\Exception $e) {}

                return back()->with('success', 'Đã từ chối đơn đăng ký đề tài.');
            }
        });
    }

    public function reviewChangeRequest(Request $request, ProjectChangeRequest $changeRequest)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'rejection_reason' => 'required_if:action,reject|nullable|string',
        ]);

        return DB::transaction(function () use ($request, $changeRequest) {
            $changeRequest = ProjectChangeRequest::where('id', $changeRequest->id)->lockForUpdate()->first();

            if ($changeRequest->status !== 'pending') {
                return back()->with('error', 'Yêu cầu này đã được xử lý trước đó.');
            }

            $student = $changeRequest->student;
            $currentProject = Project::where('id', $changeRequest->current_project_id)->lockForUpdate()->first();
            $requestedProject = Project::where('id', $changeRequest->requested_project_id)->lockForUpdate()->first();

            if ($request->action === 'approve') {
                // Check if requested project is still available
                if ($requestedProject->student_id !== null && $requestedProject->student_id != $student->id) {
                    return back()->with('error', 'Đề tài mong muốn đổi đã được phân công cho sinh viên khác.');
                }

                // 1. Release current project
                if ($currentProject) {
                    $currentProject->update([
                        'student_id' => null,
                        'status' => 'available',
                    ]);

                    // Update registration of current project to cancelled/superseded
                    Registration::where('student_id', $student->id)
                        ->where('project_id', $currentProject->id)
                        ->where('status', 'approved')
                        ->update(['status' => 'cancelled']);
                }

                // 2. Assign requested project
                $requestedProject->update([
                    'student_id' => $student->id,
                    'status' => 'assigned',
                    'assigned_at' => now(),
                ]);

                // Create or update registration for requested project
                Registration::updateOrCreate(
                    ['student_id' => $student->id, 'project_id' => $requestedProject->id],
                    [
                        'status' => 'approved',
                        'note' => 'Chuyển sang đề tài này theo Đơn xin đổi đề tài được duyệt.',
                        'reviewed_at' => now(),
                        'approved_at' => now(),
                    ]
                );

                // Reject other pending registrations for the requested project
                Registration::where('project_id', $requestedProject->id)
                    ->where('student_id', '!=', $student->id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'rejected',
                        'rejection_reason' => 'Đề tài đã được phân công cho sinh viên khác qua thủ tục đổi đề tài.',
                        'reviewed_at' => now(),
                        'rejected_at' => now(),
                    ]);

                // Mark change request approved
                $changeRequest->update([
                    'status' => 'approved',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ]);

                // Send success notification to student
                try {
                    Notification::create([
                        'user_id' => $student->user_id,
                        'title' => 'Yêu cầu đổi đề tài được phê duyệt! 🎉',
                        'message' => "Chúc mừng! Đơn xin đổi sang đề tài '{$requestedProject->name}' của bạn đã được phê duyệt.",
                        'type' => 'success',
                    ]);
                } catch (\Exception $e) {}

                ActivityLogService::log('approve_change_request', 'Lecturer', "Duyệt yêu cầu đổi đề tài cho sinh viên {$student->user->name}");

                return back()->with('success', 'Đã phê duyệt yêu cầu đổi đề tài thành công.');
            } else {
                // Reject change request
                $changeRequest->update([
                    'status' => 'rejected',
                    'rejection_reason' => $request->rejection_reason,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ]);

                try {
                    Notification::create([
                        'user_id' => $student->user_id,
                        'title' => 'Yêu cầu đổi đề tài bị từ chối ⚠️',
                        'message' => "Đơn xin đổi sang đề tài '{$requestedProject->name}' bị từ chối. Lý do: {$request->rejection_reason}",
                        'type' => 'danger',
                    ]);
                } catch (\Exception $e) {}

                ActivityLogService::log('reject_change_request', 'Lecturer', "Từ chối yêu cầu đổi đề tài của sinh viên {$student->user->name}");

                return back()->with('success', 'Đã từ chối yêu cầu đổi đề tài.');
            }
        });
    }

    public function changeRequests()
    {
        $lecturer = Auth::user()->lecturer;

        $changeRequests = ProjectChangeRequest::with(['student.user', 'currentProject', 'requestedProject'])
            ->whereHas('requestedProject', function($q) use ($lecturer) {
                $q->where('lecturer_id', $lecturer->id);
            })
            ->orWhereHas('currentProject', function($q) use ($lecturer) {
                $q->where('lecturer_id', $lecturer->id);
            })
            ->latest()
            ->get();

        return view('lecturer.change-requests', compact('lecturer', 'changeRequests'));
    }

    public function matchStudents(Project $project, \App\Services\RecommendationService $recommendationService)
    {
        $matchResult = $recommendationService->findMatchingStudentsForProject($project->id);

        return view('lecturer.students', [
            'project' => $project,
            'matchResult' => $matchResult,
        ]);
    }

    public function projects()
    {
        $lecturer = Auth::user()->lecturer;

        $projects = Project::where('lecturer_id', $lecturer->id)
            ->withCount(['registrations as pending_count' => function($q) {
                $q->where('status', 'pending');
            }])
            ->get();

        $pendingRegistrations = Registration::with(['student.user', 'project'])
            ->whereHas('project', function($q) use ($lecturer) {
                $q->where('lecturer_id', $lecturer->id);
            })
            ->latest()
            ->get();

        return view('lecturer.dashboard', compact('lecturer', 'projects', 'pendingRegistrations'));
    }

    public function registrations()
    {
        $lecturer = Auth::user()->lecturer;

        $projects = Project::where('lecturer_id', $lecturer->id)->get();

        $pendingRegistrations = Registration::with(['student.user', 'project'])
            ->whereHas('project', function($q) use ($lecturer) {
                $q->where('lecturer_id', $lecturer->id);
            })
            ->latest()
            ->get();

        return view('lecturer.dashboard', compact('lecturer', 'projects', 'pendingRegistrations'));
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->latest()->get();
        $user->notifications()->where('is_read', false)->update(['is_read' => true]);

        return view('student.notifications', compact('notifications'));
    }
}
