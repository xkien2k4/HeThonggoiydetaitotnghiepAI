@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-white mb-0"><i class="fa-solid fa-user-pen text-primary me-2"></i> Hồ Sơ Năng Lực Sinh Viên</h4>
        <div class="badge bg-primary fs-6">Độ hoàn thiện: {{ $student->profile_completion }}%</div>
    </div>

    <form action="{{ route('student.profile.update') }}" method="POST">
        @csrf
        
        <!-- 1. General Info -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label text-light">Ngành Học</label>
                <input type="text" name="major" value="{{ old('major', $student->major) }}" class="form-control bg-dark text-light border-secondary" required>
            </div>
            <div class="col-md-4">
                <label class="form-label text-light">Điểm Tích Lũy (GPA 4.0)</label>
                <input type="number" step="0.01" min="0" max="4.00" name="gpa" value="{{ old('gpa', $student->gpa) }}" class="form-control bg-dark text-light border-secondary" required>
            </div>
            <div class="col-md-4">
                <label class="form-label text-light">Độ Khó Mong Muốn</label>
                <select name="preferred_difficulty" class="form-select bg-dark text-light border-secondary">
                    <option value="easy" {{ $student->preferred_difficulty == 'easy' ? 'selected' : '' }}>Dễ (Easy)</option>
                    <option value="medium" {{ $student->preferred_difficulty == 'medium' ? 'selected' : '' }}>Trung Bình (Medium)</option>
                    <option value="hard" {{ $student->preferred_difficulty == 'hard' ? 'selected' : '' }}>Khó (Hard)</option>
                    <option value="very_hard" {{ $student->preferred_difficulty == 'very_hard' ? 'selected' : '' }}>Rất Khó (Very Hard)</option>
                </select>
            </div>
        </div>

        <!-- 2. Career Goal -->
        <div class="mb-4">
            <label class="form-label text-light">Định Hướng Nghề Nghiệp (Career Goal)</label>
            <select name="career_goal_id" class="form-select bg-dark text-light border-secondary">
                <option value="">-- Chọn định hướng --</option>
                @foreach($allCareerGoals as $cg)
                    <option value="{{ $cg->id }}" {{ $student->career_goal_id == $cg->id ? 'selected' : '' }}>{{ $cg->name }} - {{ $cg->description }}</option>
                @endforeach
            </select>
        </div>

        <!-- 3. Skills & Levels -->
        <div class="mb-4">
            <label class="form-label text-light fw-bold">Kỹ Năng Đã Biết & Cấp Độ (0 - 4)</label>
            <div class="row g-2">
                @foreach($allSkills as $sk)
                    @php
                        $userSkill = $student->skills->firstWhere('id', $sk->id);
                        $isChecked = $userSkill !== null;
                        $level = $userSkill ? $userSkill->pivot->level : 1;
                    @endphp
                    <div class="col-md-4">
                        <div class="p-2 bg-dark rounded border border-secondary d-flex align-items-center justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="skills[]" value="{{ $sk->id }}" id="sk_{{ $sk->id }}" {{ $isChecked ? 'checked' : '' }}>
                                <label class="form-check-label text-light small" for="sk_{{ $sk->id }}">{{ $sk->name }}</label>
                            </div>
                            <select name="skill_levels[{{ $sk->id }}]" class="form-select form-select-sm bg-secondary text-light w-auto">
                                <option value="1" {{ $level == 1 ? 'selected' : '' }}>1: Cơ bản</option>
                                <option value="2" {{ $level == 2 ? 'selected' : '' }}>2: Khá</option>
                                <option value="3" {{ $level == 3 ? 'selected' : '' }}>3: Tốt</option>
                                <option value="4" {{ $level == 4 ? 'selected' : '' }}>4: Thành thạo</option>
                            </select>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 4. Subjects & Scores -->
        <div class="mb-4">
            <label class="form-label text-light fw-bold">Môn Học Thế Mạnh & Điểm Số (0 - 10)</label>
            <div class="row g-2">
                @foreach($allSubjects as $sub)
                    @php
                        $userSub = $student->subjects->firstWhere('id', $sub->id);
                        $isChecked = $userSub !== null;
                        $score = $userSub ? $userSub->pivot->score : 8.0;
                    @endphp
                    <div class="col-md-6">
                        <div class="p-2 bg-dark rounded border border-secondary d-flex align-items-center justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="subjects[]" value="{{ $sub->id }}" id="sub_{{ $sub->id }}" {{ $isChecked ? 'checked' : '' }}>
                                <label class="form-check-label text-light small" for="sub_{{ $sub->id }}">{{ $sub->code }} - {{ $sub->name }}</label>
                            </div>
                            <input type="number" step="0.1" min="0" max="10" name="subject_scores[{{ $sub->id }}]" value="{{ $score }}" class="form-control form-control-sm bg-secondary text-light w-25 text-center">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary fw-bold px-4 py-2"><i class="fa-solid fa-floppy-disk me-1"></i> Lưu Cập Nhật Hồ Sơ</button>
    </form>
</div>
@endsection
