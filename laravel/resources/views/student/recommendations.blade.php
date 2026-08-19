@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Student Summary Sidebar -->
    <div class="col-lg-4">
        <div class="card p-4 shadow-sm mb-4">
            <h5 class="fw-bold mb-3 text-primary d-flex align-items-center gap-2">
                <i class="fa-solid fa-id-card"></i> Hồ Sơ Sinh Viên
            </h5>
            <div class="mb-3 border-bottom border-secondary pb-3">
                <div class="h5 mb-1 text-white">{{ $data['student']['name'] }}</div>
                <div class="text-secondary small">Mã SV: {{ $data['student']['student_code'] }}</div>
                <div class="text-secondary small">Ngành: {{ $data['student']['major'] }}</div>
                <div class="text-warning font-monospace mt-1"><i class="fa-solid fa-star me-1"></i> GPA: {{ number_format($data['student']['gpa'], 2) }} / 4.00</div>
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small text-uppercase">Định hướng nghề nghiệp</label>
                <div class="fw-bold text-info"><i class="fa-solid fa-bullseye me-1"></i> {{ $data['student']['career_goal'] }}</div>
            </div>

            <a href="{{ route('student.profile') }}" class="btn btn-outline-light btn-sm w-100 mt-2">
                <i class="fa-solid fa-pen-to-square me-1"></i> Chỉnh Sửa Hồ Sơ Kỹ Năng
            </a>
        </div>

        <!-- AI Advice Box -->
        <div class="card p-4 border-info shadow-sm mb-4">
            <h6 class="fw-bold text-info d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Lời Khuyên Chiến Lược từ Gemini AI
            </h6>
            <p class="small text-light mb-0 leading-relaxed">
                "{{ $data['overall_advice'] }}"
            </p>
        </div>

        <!-- PHẦN 9: AI Feedback Widget -->
        <div class="card p-4 border-primary shadow-sm">
            <h6 class="fw-bold text-white d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-comments text-primary"></i> Đánh giá kết quả gợi ý
            </h6>
            <p class="small text-muted mb-3">Bạn thấy kết quả gợi ý AI này có hữu ích cho bạn không?</p>
            <form action="{{ route('student.feedback.store') }}" method="POST">
                @csrf
                <div class="mb-3 d-flex gap-2">
                    <button type="submit" name="rating" value="5" class="btn btn-outline-success btn-sm w-50">
                        <i class="fa-solid fa-thumbs-up me-1"></i> Hữu ích (5★)
                    </button>
                    <button type="submit" name="rating" value="1" class="btn btn-outline-danger btn-sm w-50">
                        <i class="fa-solid fa-thumbs-down me-1"></i> Chưa tốt (1★)
                    </button>
                </div>
                <div class="mb-2">
                    <input type="text" name="comment" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="Góp ý thêm (không bắt buộc)...">
                </div>
            </form>
        </div>
    </div>

    <!-- Recommendations List -->
    <div class="col-lg-8">
        <!-- PHẦN 7: Alternative Warning & Suggestion Box -->
        @if(!empty($data['needs_alternative']))
            <div class="alert alert-warning border-warning shadow-sm mb-4">
                <h5 class="fw-bold alert-heading d-flex align-items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation"></i> Cảnh báo khả năng hoàn thành
                </h5>
                <p class="mb-2">{{ $data['alternative_warning'] }} Hệ thống đề xuất các đề tài thay thế vừa sức hơn bên dưới:</p>
                <div class="row g-2 mt-2">
                    @foreach($data['alternative_projects'] as $alt)
                        <div class="col-md-4">
                            <div class="p-2 bg-dark rounded border border-warning">
                                <div class="fw-bold text-warning small text-truncate">{{ $alt['project_name'] }}</div>
                                <div class="d-flex justify-content-between micro text-muted mt-1">
                                    <span>Độ khớp: {{ $alt['matching_score'] }}%</span>
                                    <span class="text-success fw-bold">Hoàn thành: {{ $alt['completion_probability'] }}%</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="fw-bold text-white mb-0 d-flex align-items-center gap-2">
                <i class="fa-solid fa-trophy text-warning"></i> TOP 5 Đề Tài Đề Xuất Phù Hợp Nhất
            </h4>
            <span class="badge bg-primary px-3 py-2 rounded-pill">Đã phân tích 5 đề tài</span>
        </div>

        @foreach($data['recommendations'] as $rec)
            <div class="card mb-4 p-4 shadow-lg border border-secondary">
                <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                    <div>
                        <span class="badge bg-warning text-dark fw-bold me-2">TOP {{ $rec['rank'] }}</span>
                        <span class="badge bg-secondary text-light">{{ $rec['category'] }}</span>
                        <h5 class="fw-bold text-white mt-2 mb-1">{{ $rec['project_name'] }}</h5>
                        <div class="text-secondary small"><i class="fa-solid fa-user-tie me-1"></i> Giảng viên: {{ $rec['lecturer_name'] }} | Mã: {{ $rec['project_code'] }}</div>
                    </div>
                    <div class="text-end shrink-0">
                        <div class="h3 fw-extrabold text-success mb-0">{{ number_format($rec['matching_score'], 1) }}%</div>
                        <div class="small text-secondary">Độ Phù Hợp</div>
                    </div>
                </div>

                <!-- PHẦN 6: Dual Progress Bars (Matching Score & Completion Probability) -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between micro text-muted mb-1">
                            <span>Chỉ số Phù hợp:</span>
                            <span class="fw-bold text-info">{{ $rec['matching_score'] }}%</span>
                        </div>
                        <div class="progress bg-dark" style="height: 8px;">
                            <div class="progress-bar bg-info" style="width: {{ $rec['matching_score'] }}%"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between micro text-muted mb-1">
                            <span>Khả năng hoàn thành:</span>
                            <span class="fw-bold text-success">{{ $rec['completion_probability'] }}%</span>
                        </div>
                        <div class="progress bg-dark" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $rec['completion_probability'] }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Score Breakdown Pills -->
                <div class="row g-2 text-center small mb-3">
                    <div class="col-4 col-md-2"><div class="bg-dark p-2 rounded border border-secondary"><div class="text-muted micro">Kỹ năng</div><div class="fw-bold text-info">{{ $rec['score_breakdown']['skill_score'] }}%</div></div></div>
                    <div class="col-4 col-md-2"><div class="bg-dark p-2 rounded border border-secondary"><div class="text-muted micro">Sở thích</div><div class="fw-bold text-info">{{ $rec['score_breakdown']['interest_score'] }}%</div></div></div>
                    <div class="col-4 col-md-2"><div class="bg-dark p-2 rounded border border-secondary"><div class="text-muted micro">Học tập</div><div class="fw-bold text-info">{{ $rec['score_breakdown']['academic_score'] }}%</div></div></div>
                    <div class="col-4 col-md-2"><div class="bg-dark p-2 rounded border border-secondary"><div class="text-muted micro">Nghề nghiệp</div><div class="fw-bold text-info">{{ $rec['score_breakdown']['career_score'] }}%</div></div></div>
                    <div class="col-4 col-md-2"><div class="bg-dark p-2 rounded border border-secondary"><div class="text-muted micro">Công nghệ</div><div class="fw-bold text-info">{{ $rec['score_breakdown']['technology_score'] }}%</div></div></div>
                    <div class="col-4 col-md-2"><div class="bg-dark p-2 rounded border border-secondary"><div class="text-muted micro">Độ khó</div><div class="fw-bold text-info">{{ $rec['score_breakdown']['difficulty_score'] }}%</div></div></div>
                </div>

                <!-- AI Reason -->
                <div class="bg-dark p-3 rounded-3 border-start border-4 border-primary mb-3">
                    <div class="fw-bold text-primary mb-1 small"><i class="fa-solid fa-brain me-1"></i> Lý do Gemini AI đề xuất:</div>
                    <div class="small text-light">{{ $rec['reason'] }}</div>
                </div>

                <!-- Skills -->
                <div class="row g-3 mb-3 small">
                    <div class="col-md-6">
                        <div class="fw-bold text-success mb-1"><i class="fa-solid fa-check-circle me-1"></i> Kỹ năng đã có:</div>
                        <div class="d-flex flex-wrap gap-1">
                            @forelse($rec['matched_skills'] as $mSkill)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $mSkill }}</span>
                            @empty
                                <span class="text-muted">Chưa ghi nhận</span>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-bold text-danger mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Kỹ năng còn thiếu:</div>
                        <div class="d-flex flex-wrap gap-1">
                            @forelse($rec['missing_skills'] as $misSkill)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $misSkill }}</span>
                            @empty
                                <span class="badge bg-success-subtle text-success">Đã đáp ứng đầy đủ</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary">
                    <a href="{{ route('projects.show', $rec['project_id']) }}" class="btn btn-sm btn-outline-info">
                        <i class="fa-solid fa-circle-info me-1"></i> Xem Chi Tiết
                    </a>

                    <div class="d-flex gap-2">
                        <form action="{{ route('student.project.favorite', $rec['project_id']) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                <i class="fa-solid fa-star me-1"></i> Lưu Yêu Thích
                            </button>
                        </form>

                        <form action="{{ route('student.project.register', $rec['project_id']) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary fw-bold px-3">
                                <i class="fa-solid fa-paper-plane me-1"></i> Đăng Ký Đề Tài
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
