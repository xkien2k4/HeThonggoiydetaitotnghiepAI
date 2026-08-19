@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge bg-secondary mb-1">{{ $project->code }}</span>
                    <span class="badge bg-info text-dark me-1">{{ $project->category }}</span>
                    <span class="badge bg-warning text-dark">{{ strtoupper($project->difficulty) }}</span>
                    <h3 class="fw-bold text-white mt-2 mb-1">{{ $project->name }}</h3>
                </div>
                <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại</a>
            </div>

            <div class="mb-4 text-light leading-relaxed border-bottom border-secondary pb-4">
                <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-align-left me-1"></i> Mô tả chi tiết đề tài:</h6>
                <p class="mb-0">{{ $project->description }}</p>
            </div>

            <!-- Required Skills & Technologies -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-code me-1"></i> Kỹ năng yêu cầu:</h6>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse($project->requiredSkills as $rSk)
                            <span class="badge bg-dark border border-secondary text-light p-2">
                                {{ $rSk->name }} (Cấp {{ $rSk->pivot->required_level ?? 1 }}+)
                            </span>
                        @empty
                            <span class="text-muted small">Không yêu cầu đặc thù</span>
                        @endforelse
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-microchip me-1"></i> Công nghệ sử dụng:</h6>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse($project->technologies as $tech)
                            <span class="badge bg-secondary p-2">{{ $tech->name }}</span>
                        @empty
                            <span class="text-muted small">Tự chọn công nghệ</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Single Project AI Analysis Box if requested -->
            @if(isset($analysis))
                <div class="p-4 bg-dark rounded border border-primary mt-3">
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-brain me-2"></i> Kết Quả Phân Tích AI Chi Tiết Cho Đề Tài Này</h5>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="text-muted micro">Độ phù hợp với hồ sơ của bạn:</div>
                            <div class="h3 fw-bold text-success">{{ $analysis['matching_score'] }}%</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted micro">Khả năng hoàn thành đề tài:</div>
                            <div class="h3 fw-bold text-info">{{ $analysis['completion_probability'] }}%</div>
                        </div>
                    </div>
                    <div class="p-3 bg-secondary bg-opacity-20 rounded mb-3 text-light small">
                        <strong>Đánh giá từ Gemini AI:</strong> {{ $analysis['reason'] }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Lecturer & Registration Sidebar -->
    <div class="col-lg-4">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-user-tie text-primary me-2"></i> Giảng Viên Hướng Dẫn</h5>
            <div class="fw-bold text-light fs-5">{{ $project->lecturer->user->name ?? 'N/A' }}</div>
            <div class="text-muted small mb-2">{{ $project->lecturer->academic_rank }} - {{ $project->lecturer->department }}</div>
            <div class="text-muted micro">Chuyên ngành hẹp: {{ $project->lecturer->research_interests }}</div>
        </div>

        @auth
            @if(Auth::user()->isStudent())
                <div class="card p-4 border-primary">
                    <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-paper-plane text-primary me-2"></i> Hành Động</h5>
                    
                    <!-- Single Project AI Analysis Button (PHẦN 13) -->
                    <form action="{{ route('projects.analyze', $project->id) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-outline-info w-100 fw-bold py-2">
                            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Phân Tích AI Cho Đề Tài Này
                        </button>
                    </form>

                    <!-- Register Button -->
                    <form action="{{ route('student.project.register', $project->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="fa-solid fa-check-to-slot me-1"></i> Đăng Ký Đề Tài
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</div>
@endsection
